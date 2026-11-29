<?php

namespace App\Exports;

use App\Exports\Sheets\TableSheet;
use App\Models\Sale;
use App\Support\PaymentMethod;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Ventes & factures d'une période :
 *  - une ligne par vente/facture (client, vendeur, moyen de paiement, remise, statut)
 *  - le détail des articles, services et confections vendus
 *  - les récapitulatifs par moyen de paiement et par vendeur
 * Les factures annulées apparaissent mais sont exclues des totaux.
 */
class SalesExport implements WithMultipleSheets
{
    public function __construct(
        private int $branchId,
        private Carbon $start,
        private Carbon $end,
    ) {}

    public function sheets(): array
    {
        $sales = Sale::withCancelled()->with([
            'invoice', 'user', 'client',
            'saleItems.product', 'saleServices.service', 'saleConfections.confection',
        ])
            ->where('branch_id', $this->branchId)
            ->whereBetween('sold_at', [$this->start, $this->end])
            ->orderBy('sold_at')
            ->get();

        $isCancelled = fn (Sale $s) => $s->invoice?->status === 'cancelled';
        $valid = $sales->reject($isCancelled);

        // ── Ventes / factures ─────────────────────────────────────────
        $salesRows = $sales->map(fn (Sale $s) => [
            $s->sold_at?->format('d/m/Y H:i'),
            $s->invoice->invoice_number ?? '— (non facturée)',
            $s->client->name ?? $s->invoice?->client_name ?? 'Anonyme',
            $s->client->phone ?? $s->invoice?->client_phone ?? '',
            $s->user->name ?? '—',
            PaymentMethod::label($s->payment_method),
            (float) $s->subtotal,
            (float) $s->discount_amount,
            (float) $s->total_amount,
            $isCancelled($s) ? 'Annulée' : 'Active',
        ])->all();

        // ── Détail des lignes ─────────────────────────────────────────
        $lines = [];
        foreach ($sales as $s) {
            $ref    = $s->invoice->invoice_number ?? "Vente #{$s->id}";
            $date   = $s->sold_at?->format('d/m/Y');
            $status = $isCancelled($s) ? 'Annulée' : 'Active';

            foreach ($s->saleItems as $i) {
                $lines[] = [$date, $ref, 'Article', $i->product->name ?? '—', $i->quantity, (float) $i->unit_price, (float) $i->total_price, $status];
            }
            foreach ($s->saleConfections as $c) {
                $lines[] = [$date, $ref, 'Confection', $c->confection->name ?? '—', $c->quantity, (float) $c->unit_price, (float) $c->total_price, $status];
            }
            foreach ($s->saleServices as $sv) {
                $lines[] = [$date, $ref, 'Service', $sv->service->name ?? '—', 1, (float) $sv->price, (float) $sv->price, $status];
            }
        }

        // ── Récap par moyen de paiement ──────────────────────────────
        $byMethod = collect(PaymentMethod::keys())->map(function ($m) use ($valid) {
            $group = $valid->where('payment_method', $m);
            return [PaymentMethod::label($m), $group->count(), (float) $group->sum('total_amount')];
        })->all();

        // ── Récap par vendeur ─────────────────────────────────────────
        $bySeller = $valid->groupBy(fn ($s) => $s->user->name ?? '—')
            ->map(fn ($group, $name) => [$name, $group->count(), (float) $group->sum('total_amount')])
            ->sortByDesc(fn ($r) => $r[2])
            ->values()->all();

        $total = (float) $valid->sum('total_amount');
        $label = $this->start->format('d/m/Y') . ' → ' . $this->end->format('d/m/Y');

        return [
            new TableSheet(
                'Ventes',
                ['Date', 'N° facture', 'Client', 'Téléphone', 'Vendeur', 'Moyen de paiement', 'Sous-total', 'Remise', 'Total (FCFA)', 'Statut'],
                $salesRows,
                ["TOTAL {$label}", '', '', '', '', '', (float) $valid->sum('subtotal'), (float) $valid->sum('discount_amount'), $total, 'hors annulées'],
            ),
            new TableSheet(
                'Détail des lignes',
                ['Date', 'N° facture', 'Type', 'Désignation', 'Quantité', 'Prix unitaire', 'Total', 'Statut'],
                $lines,
            ),
            new TableSheet(
                'Par moyen de paiement',
                ['Moyen de paiement', 'Nb ventes', 'Montant (FCFA)'],
                $byMethod,
                ['TOTAL', $valid->count(), $total],
            ),
            new TableSheet(
                'Par vendeur',
                ['Vendeur', 'Nb ventes', 'Montant (FCFA)'],
                $bySeller,
                ['TOTAL', $valid->count(), $total],
            ),
        ];
    }
}
