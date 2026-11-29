<?php

use App\Support\PaymentMethod;

it('liste les six moyens de paiement acceptés', function () {
    expect(PaymentMethod::keys())
        ->toBe(['cash', 'amana', 'nita', 'wave', 'western_union', 'moneygram']);
});

it('génère la règle de validation Laravel', function () {
    expect(PaymentMethod::rule())->toBe('in:cash,amana,nita,wave,western_union,moneygram');
});

it('retourne un libellé lisible, même pour une valeur inconnue', function () {
    expect(PaymentMethod::label('western_union'))->toBe('Western Union')
        ->and(PaymentMethod::label('cash'))->toBe('Espèces')
        ->and(PaymentMethod::label('autre'))->toBe('autre')
        ->and(PaymentMethod::label(null))->toBe('—');
});
