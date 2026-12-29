<?php

namespace App\Exports;

use App\Exports\Sheets\TableSheet;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** État du stock d'une boutique + mouvements des 30 derniers jours. */
class StockExport implements WithMultipleSheets
{
    private const MOVE = ['in' => 'Entrée', 'out' => 'Sortie', 'loss' => 'Perte'];

    public function __construct(private int $branchId) {}

    public function sheets(): array
    {
        $products = Product::where('branch_id', $this->branchId)->orderBy('name')->get();
        $costs    = Product::purchasePrices($products, $this->branchId);

        $rows = $products->map(function (Product $p) use ($costs) {
            $cost   = $costs[$p->id];
            $status = match (true) {
                $p->stock_quantity <= 0                    => 'Rupture',
                $p->stock_quantity <= $p->alert_threshold  => 'Stock bas',
                default                                    => 'OK',
            };

            return [
                $p->name,
                $p->stock_quantity,
                $p->alert_threshold,
                $status,
                $cost ?? '',
                (float) $p->price,
                $cost !== null ? $p->stock_quantity * $cost : '',
                $p->stock_quantity * (float) $p->price,
            ];
        })->all();

        $since = Carbon::now()->subDays(30)->startOfDay();
        $moves = StockMovement::with('product')
            ->where('branch_id', $this->branchId)
            ->where('created_at', '>=', $since)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($m) => [
                $m->created_at?->format('d/m/Y H:i'),
                $m->product->name ?? '—',
                self::MOVE[$m->type] ?? $m->type,
                $m->quantity,
                $m->reason,
            ])->all();

        return [
            new TableSheet(
                'Stock au ' . now()->format('d-m-Y'),
                ['Produit', 'Quantité', 'Seuil alerte', 'État', 'Prix achat', 'Prix vente', 'Valeur (achat)', 'Valeur (vente)'],
                $rows,
                [
                    'TOTAL', $products->sum('stock_quantity'), '', '', '', '',
                    (float) $products->sum(fn ($p) => $p->stock_quantity * (float) $costs[$p->id]),
                    (float) $products->sum(fn ($p) => $p->stock_quantity * (float) $p->price),
                ],
            ),
            new TableSheet(
                'Mouvements 30 jours',
                ['Date', 'Produit', 'Type', 'Quantité', 'Motif'],
                $moves,
            ),
        ];
    }
}
