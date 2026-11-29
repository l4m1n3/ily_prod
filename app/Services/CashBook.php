<?php

namespace App\Services;

use App\Models\CashRegister;
use App\Models\CashTransfer;
use App\Models\Expense;
use App\Models\Invoice;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\QueryException;

/**
 * Caisse (espèces) d'une boutique.
 *
 * Règles (reprises de ExpenseController) :
 *  - entrées  : factures actives payées en espèces, datées par sold_at ;
 *  - sorties  : dépenses espèces "payé", datées par created_at (immuable) ;
 *  - transferts entrants / sortants, datés par created_at ;
 *  - un snapshot CashRegister mémorise le solde d'ouverture de chaque jour.
 */
class CashBook
{
    /** Solde net des mouvements espèces entre deux dates incluses ($from null = depuis toujours). */
    public function movementsBetween(int $branchId, ?string $from, string $to): float
    {
        $t = $this->totalsBetween($branchId, $from, $to);

        return $t['sales'] + $t['transfers_in'] - $t['expenses'] - $t['transfers_out'];
    }

    /** Solde d'ouverture du jour (crée le snapshot du jour au besoin). */
    public function todayOpeningBalance(int $branchId): float
    {
        $today = Carbon::today();

        $register = CashRegister::where('branch_id', $branchId)
            ->whereDate('register_date', $today->toDateString())
            ->first();

        if ($register) {
            return (float) $register->opening_balance;
        }

        $last = CashRegister::where('branch_id', $branchId)
            ->whereDate('register_date', '<', $today->toDateString())
            ->orderByDesc('register_date')
            ->first();

        $yesterday = $today->copy()->subDay()->toDateString();
        $opening = $last
            ? (float) $last->opening_balance + $this->movementsBetween($branchId, $last->register_date->toDateString(), $yesterday)
            : $this->movementsBetween($branchId, null, $yesterday);
        $opening = max(0, $opening);

        try {
            CashRegister::create([
                'branch_id'       => $branchId,
                'register_date'   => $today->toDateString(),
                'opening_balance' => $opening,
            ]);
        } catch (QueryException) {
            $opening = (float) CashRegister::where('branch_id', $branchId)
                ->whereDate('register_date', $today->toDateString())
                ->value('opening_balance');
        }

        return $opening;
    }

    /** Espèces actuellement en caisse. */
    public function available(int $branchId): float
    {
        $today = Carbon::today()->toDateString();

        return max(0, $this->todayOpeningBalance($branchId) + $this->movementsBetween($branchId, $today, $today));
    }

    /**
     * Caisse jour par jour : ouverture, ventes espèces, dépenses espèces,
     * transferts, clôture. Les jours futurs ne sont pas listés.
     *
     * @return list<array{date: Carbon, opening: float, sales: float, expenses: float, transfers_in: float, transfers_out: float, closing: float}>
     */
    public function daily(int $branchId, Carbon $start, Carbon $end): array
    {
        $end = $end->copy()->min(Carbon::today());
        if ($start->gt($end)) {
            return [];
        }

        // Ouverture du premier jour : snapshot s'il existe, sinon tout l'historique antérieur
        $snapshot = CashRegister::where('branch_id', $branchId)
            ->whereDate('register_date', $start->toDateString())
            ->value('opening_balance');
        $balance = $snapshot !== null
            ? (float) $snapshot
            : max(0, $this->movementsBetween($branchId, null, $start->copy()->subDay()->toDateString()));

        $days = [];
        foreach (CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay()) as $day) {
            $d = $day->toDateString();
            $t = $this->totalsBetween($branchId, $d, $d);
            $closing = $balance + $t['sales'] + $t['transfers_in'] - $t['expenses'] - $t['transfers_out'];

            $days[] = ['date' => $day->copy(), 'opening' => $balance] + $t + ['closing' => $closing];
            $balance = $closing;
        }

        return $days;
    }

    /** @return array{sales: float, expenses: float, transfers_in: float, transfers_out: float} */
    private function totalsBetween(int $branchId, ?string $from, string $to): array
    {
        $sales = Invoice::whereHas('sale', function ($q) use ($branchId, $from, $to) {
            $q->where('branch_id', $branchId)
                ->where('payment_method', 'cash')
                ->whereDate('sold_at', '<=', $to)
                ->when($from, fn ($q) => $q->whereDate('sold_at', '>=', $from));
        })->sum('total_amount');

        $expenses = Expense::where('branch_id', $branchId)
            ->where('payment_method', 'cash')
            ->where('status', 'payé')
            ->whereDate('created_at', '<=', $to)
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->sum('amount');

        $transfer = fn (string $column) => (float) CashTransfer::where('branch_id', $branchId)
            ->where($column, 'cash')
            ->whereDate('created_at', '<=', $to)
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->sum('amount');

        return [
            'sales'         => (float) $sales,
            'expenses'      => (float) $expenses,
            'transfers_in'  => $transfer('to_method'),
            'transfers_out' => $transfer('from_method'),
        ];
    }
}
