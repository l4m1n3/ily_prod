<?php

namespace App\Exports;

use App\Exports\Sheets\TableSheet;
use App\Models\PurchaseOrder;
use App\Support\PaymentMethod;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** Liste des bons de commande d'une boutique + détail des lignes. */
class PurchaseOrdersExport implements WithMultipleSheets
{
    public const STATUS = [
        'pending'   => 'En attente',
        'received'  => 'Réceptionné',
        'cancelled' => 'Annulé',
    ];

    public function __construct(
        private int $branchId,
        private ?Carbon $start = null,
        private ?Carbon $end = null,
    ) {}

    public function sheets(): array
    {
        $orders = PurchaseOrder::with(['supplier', 'user', 'items.product'])
            ->where('branch_id', $this->branchId)
            ->when($this->start, fn ($q) => $q->where('ordered_at', '>=', $this->start))
            ->when($this->end, fn ($q) => $q->where('ordered_at', '<=', $this->end))
            ->orderBy('ordered_at')
            ->get();

        $ordersRows = $orders->map(fn ($o) => [
            'BC-' . str_pad($o->id, 5, '0', STR_PAD_LEFT),
            $o->ordered_at?->format('d/m/Y'),
            $o->supplier->name ?? '—',
            self::STATUS[$o->status] ?? $o->status,
            $o->items->count(),
            (float) $o->total_amount,
            PaymentMethod::label($o->payment_method),
            $o->received_at?->format('d/m/Y') ?? '—',
            $o->user->name ?? '—',
            $o->notes,
        ])->all();

        $lineRows = [];
        foreach ($orders as $o) {
            foreach ($o->items as $item) {
                $lineRows[] = [
                    'BC-' . str_pad($o->id, 5, '0', STR_PAD_LEFT),
                    $o->supplier->name ?? '—',
                    $item->product->name ?? '—',
                    $item->quantity_ordered,
                    $item->quantity_received,
                    (float) $item->purchase_price,
                    (float) $item->selling_price,
                    $item->quantity_ordered * (float) $item->purchase_price,
                ];
            }
        }

        return [
            new TableSheet(
                'Bons de commande',
                ['N°', 'Date', 'Fournisseur', 'Statut', 'Nb articles', 'Montant (FCFA)', 'Moyen de paiement', 'Reçu le', 'Créé par', 'Notes'],
                $ordersRows,
                ['TOTAL', '', '', '', '', (float) $orders->where('status', '!=', 'cancelled')->sum('total_amount'), '(hors annulés)', '', '', ''],
            ),
            new TableSheet(
                'Détail des lignes',
                ['N° bon', 'Fournisseur', 'Produit', 'Qté commandée', 'Qté reçue', 'Prix achat', 'Prix vente', 'Total ligne'],
                $lineRows,
            ),
        ];
    }
}
