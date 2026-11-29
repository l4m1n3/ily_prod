<?php

namespace App\Exports;

use App\Models\PurchaseOrder;
use App\Support\PaymentMethod;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Un bon de commande, mis en page pour être envoyé au fournisseur. */
class PurchaseOrderExport implements FromArray, WithTitle, ShouldAutoSize, WithStyles, WithStrictNullComparison
{
    private int $tableHeaderRow = 0;
    private int $totalRow = 0;

    public function __construct(private PurchaseOrder $order)
    {
        $this->order->loadMissing(['supplier', 'user', 'branch', 'items.product']);
    }

    public function title(): string
    {
        return 'BC-' . str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
    }

    public function array(): array
    {
        $o = $this->order;

        $rows = [
            ['BON DE COMMANDE ' . $this->title()],
            [" "],
            ['Boutique', $o->branch->name ?? '—'],
            ['Date', $o->ordered_at?->format('d/m/Y H:i')],
            ['Statut', PurchaseOrdersExport::STATUS[$o->status] ?? $o->status],
            ['Créé par', $o->user->name ?? '—'],
            ['Moyen de paiement', PaymentMethod::label($o->payment_method)],
            [" "],
            ['Fournisseur', $o->supplier->name ?? '—'],
            ['Téléphone', $o->supplier->phone ?? '—'],
            ['Email', $o->supplier->email ?? '—'],
            ['Adresse', $o->supplier->address ?? '—'],
            [" "],
            ['Produit', 'Qté commandée', 'Qté reçue', 'Prix achat unitaire', 'Total'],
        ];
        $this->tableHeaderRow = count($rows);

        foreach ($o->items as $item) {
            $rows[] = [
                $item->product->name ?? '—',
                $item->quantity_ordered,
                $item->quantity_received,
                (float) $item->purchase_price,
                $item->quantity_ordered * (float) $item->purchase_price,
            ];
        }

        $rows[] = ['TOTAL', $o->items->sum('quantity_ordered'), $o->items->sum('quantity_received'), '', (float) $o->total_amount];
        $this->totalRow = count($rows);

        if ($o->notes) {
            $rows[] = ['Notes', $o->notes];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '6A0DAD']]],
            'A3:A12' => ['font' => ['bold' => true]],
            $this->tableHeaderRow => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '6A0DAD']],
            ],
            $this->totalRow => ['font' => ['bold' => true]],
        ];
    }
}
