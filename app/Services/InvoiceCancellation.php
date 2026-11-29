<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Models\Client;
use App\Models\Confection;
use App\Models\ConfectionProduction;
use App\Models\CreditNote;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Annulation d'une facture : on ne supprime rien, on émet une facture d'avoir.
 *
 *  - la facture passe en "cancelled" et sa vente sort de tous les calculs
 *    (CA, caisse, soldes, rapports) grâce aux scopes globaux Invoice/Sale ;
 *  - un avoir AV-xxxxxx garde la trace : qui, quand, pourquoi, combien ;
 *  - les articles et confections peuvent être remis en stock ;
 *  - les totaux du client et les soldes de caisse sont recalculés.
 */
class InvoiceCancellation
{
    public function cancel(Invoice $invoice, User $user, string $reason, bool $restock): CreditNote
    {
        return DB::transaction(function () use ($invoice, $user, $reason, $restock) {
            /** @var Invoice $invoice */
            $invoice = Invoice::withCancelled()->lockForUpdate()->findOrFail($invoice->id);

            if ($invoice->status === 'cancelled') {
                throw new RuntimeException("La facture {$invoice->invoice_number} est déjà annulée.");
            }

            $sale = $invoice->sale()->with(['saleItems', 'saleConfections'])->first();

            $invoice->update(['status' => 'cancelled']);

            $note = CreditNote::create([
                'number'         => 'AV-TMP-' . uniqid(),
                'invoice_id'     => $invoice->id,
                'sale_id'        => $sale?->id,
                'branch_id'      => $invoice->branch_id,
                'user_id'        => $user->id,
                'client_id'      => $sale?->client_id,
                'amount'         => $invoice->total_amount,
                'payment_method' => $sale?->payment_method,
                'reason'         => $reason,
                'restocked'      => $restock && $sale !== null,
            ]);
            $note->update(['number' => 'AV-' . str_pad($note->id, 6, '0', STR_PAD_LEFT)]);

            if ($restock && $sale) {
                $label = "Avoir {$note->number} (annulation {$invoice->invoice_number})";

                foreach ($sale->saleItems as $line) {
                    Product::whereKey($line->product_id)->increment('stock_quantity', $line->quantity);
                    StockMovement::create([
                        'product_id' => $line->product_id,
                        'type'       => 'in',
                        'quantity'   => $line->quantity,
                        'reason'     => $label,
                        'branch_id'  => $invoice->branch_id,
                    ]);
                }

                // Une confection rendue revient dans le stock de confections prêtes
                foreach ($sale->saleConfections as $line) {
                    Confection::whereKey($line->confection_id)->increment('stock_quantity', $line->quantity);
                    ConfectionProduction::create([
                        'confection_id' => $line->confection_id,
                        'branch_id'     => $invoice->branch_id,
                        'user_id'       => $user->id,
                        'quantity'      => $line->quantity,
                        'reason'        => $label,
                    ]);
                }
            }

            if ($sale?->client_id) {
                Client::find($sale->client_id)?->recomputeTotals();
            }

            // Les soldes de caisse d'ouverture calculés après la vente ne sont plus justes
            if ($sale && $sale->payment_method === 'cash') {
                CashRegister::where('branch_id', $invoice->branch_id)
                    ->whereDate('register_date', '>', $sale->sold_at->toDateString())
                    ->delete();
            }

            activity_log(
                'invoice_cancelled',
                "Facture {$invoice->invoice_number} annulée — avoir {$note->number} de "
                . number_format($note->amount, 0, ',', ' ') . " FCFA. Motif : {$reason}"
                . ($note->restocked ? ' (articles remis en stock)' : '')
            );

            return $note;
        });
    }
}
