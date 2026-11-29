<?php
namespace App\Exports\Sheets;

class PaymentsSheet extends TableSheet
{
    public function __construct($data)
    {
        $rows = array_map(fn ($r) => [
            $r['label'],
            $r['in'],
            $r['out'],
            $r['in'] - $r['out'],
        ], $data['paymentBreakdown']);

        $sum = fn ($key) => array_sum(array_column($data['paymentBreakdown'], $key));

        parent::__construct(
            'Moyens de paiement',
            ['Moyen de paiement', 'Encaissé (ventes)', 'Décaissé (dépenses payées)', 'Net'],
            $rows,
            ['TOTAL', $sum('in'), $sum('out'), $sum('in') - $sum('out')],
        );
    }
}
