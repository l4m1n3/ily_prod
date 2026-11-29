<?php
namespace App\Exports\Sheets;

use App\Support\PaymentMethod;

class ExpensesSheet extends TableSheet
{
    public function __construct($data)
    {
        $expenses = $data['expenses'];

        parent::__construct(
            'Dépenses',
            ['Date', 'Intitulé', 'Type', 'Moyen de paiement', 'Statut', 'Montant', 'Saisi par'],
            $expenses->map(fn ($e) => [
                \Carbon\Carbon::parse($e->expense_date)->format('d/m/Y'),
                $e->title,
                ucfirst($e->type),
                PaymentMethod::label($e->payment_method),
                $e->status,
                (float) $e->amount,
                $e->user->name ?? '—',
            ])->all(),
            ['TOTAL', '', '', '', '', (float) $expenses->sum('amount'), ''],
        );
    }
}
