<?php

namespace App\Exports;

use App\Exports\Sheets\TableSheet;
use App\Models\Expense;
use App\Support\PaymentMethod;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Rapport des dépenses : détail (avec moyen de paiement et statut)
 * + récapitulatif par moyen de paiement.
 */
class ExpensesExport implements WithMultipleSheets
{
    public function __construct(
        protected string $start,
        protected string $end,
    ) {}

    public function sheets(): array
    {
        $user = Auth::user();

        $expenses = Expense::with('user')
            ->whereBetween('expense_date', [$this->start, $this->end])
            ->where('branch_id', $user->branch_id)
            ->when($user->role === 'staff', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('expense_date')
            ->get();

        $rows = $expenses->map(fn ($e) => [
            \Carbon\Carbon::parse($e->expense_date)->format('d/m/Y'),
            $e->title,
            ucfirst($e->type),
            PaymentMethod::label($e->payment_method),
            $e->status,
            (float) $e->amount,
            $e->user->name ?? '—',
        ])->all();

        $detail = new TableSheet(
            'Dépenses',
            ['Date', 'Intitulé', 'Type', 'Moyen de paiement', 'Statut', 'Montant (FCFA)', 'Saisi par'],
            $rows,
            ['TOTAL', '', '', '', '', (float) $expenses->sum('amount'), ''],
        );

        $byMethod = collect(PaymentMethod::keys())->map(function ($m) use ($expenses) {
            $forMethod = $expenses->where('payment_method', $m);

            return [
                PaymentMethod::label($m),
                $forMethod->count(),
                (float) $forMethod->where('status', 'payé')->sum('amount'),
                (float) $forMethod->where('status', 'non payé')->sum('amount'),
                (float) $forMethod->sum('amount'),
            ];
        })->all();

        $summary = new TableSheet(
            'Par moyen de paiement',
            ['Moyen de paiement', 'Nb dépenses', 'Payé (décaissé)', 'Non payé', 'Total'],
            $byMethod,
            [
                'TOTAL',
                $expenses->count(),
                (float) $expenses->where('status', 'payé')->sum('amount'),
                (float) $expenses->where('status', 'non payé')->sum('amount'),
                (float) $expenses->sum('amount'),
            ],
        );

        return [$detail, $summary];
    }
}
