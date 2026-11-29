<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FinanceExport implements WithMultipleSheets
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new Sheets\SummarySheet($this->data),
            new Sheets\EvolutionSheet($this->data),
            new Sheets\ExpensesSheet($this->data),
            new Sheets\PaymentsSheet($this->data),
            new Sheets\TableSheet(
                'Caisse par jour',
                ['Jour', 'Ouverture', 'Ventes espèces', 'Dépenses espèces', 'Transferts entrants', 'Transferts sortants', 'Clôture'],
                array_map(fn ($d) => [
                    $d['date']->format('d/m/Y'), $d['opening'], $d['sales'], $d['expenses'],
                    $d['transfers_in'], $d['transfers_out'], $d['closing'],
                ], $this->data['cashDaily'] ?? []),
            ),
        ];
    }
}