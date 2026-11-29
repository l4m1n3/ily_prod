<?php

namespace App\Support;

/**
 * Référentiel unique des moyens de paiement (ventes, dépenses,
 * réapprovisionnements, transferts, rapports et exports).
 */
final class PaymentMethod
{
    public const LABELS = [
        'cash'          => 'Espèces',
        'amana'         => 'Amana',
        'nita'          => 'Nita',
        'wave'          => 'Wave',
        'western_union' => 'Western Union',
        'moneygram'     => 'MoneyGram',
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::LABELS);
    }

    /** Règle de validation Laravel : "in:cash,amana,…" */
    public static function rule(): string
    {
        return 'in:' . implode(',', self::keys());
    }

    public static function label(?string $key): string
    {
        return self::LABELS[$key] ?? ($key ?? '—');
    }
}
