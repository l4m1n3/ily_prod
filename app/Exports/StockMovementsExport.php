<?php

namespace App\Exports;

use App\Exports\Sheets\TableSheet;
use App\Models\StockMovement;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** Mouvements de stock d'une boutique sur une période + totaux par produit. */
class StockMovementsExport implements WithMultipleSheets
{
    private const TYPES = ['in' => 'Entrée', 'out' => 'Sortie', 'loss' => 'Perte'];

    public function __construct(
        private int $branchId,
        private Carbon $start,
        private Carbon $end,
    ) {}

    public function sheets(): array
    {
        $moves = StockMovement::with('product')
            ->where('branch_id', $this->branchId)
            ->whereBetween('created_at', [$this->start, $this->end])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $rows = $moves->map(fn ($m) => [
            $m->created_at?->format('d/m/Y H:i'),
            $m->product->name ?? '—',
            self::TYPES[$m->type] ?? $m->type,
            $m->quantity,
            $m->reason,
        ])->all();

        $sum = fn ($group, string $type) => (int) $group->where('type', $type)->sum('quantity');

        $byProduct = $moves->groupBy('product_id')
            ->map(fn ($group) => [
                $group->first()->product->name ?? '—',
                $sum($group, 'in'),
                $sum($group, 'out'),
                $sum($group, 'loss'),
            ])
            ->sortBy(fn ($r) => $r[0])
            ->values()->all();

        $label = $this->start->format('d/m/Y') . ' → ' . $this->end->format('d/m/Y');

        return [
            new TableSheet(
                'Mouvements',
                ['Date', 'Produit', 'Type', 'Quantité', 'Motif'],
                $rows,
            ),
            new TableSheet(
                'Par produit',
                ['Produit', 'Entrées', 'Sorties', 'Pertes'],
                $byProduct,
                ["TOTAL {$label}", $sum($moves, 'in'), $sum($moves, 'out'), $sum($moves, 'loss')],
            ),
        ];
    }
}
