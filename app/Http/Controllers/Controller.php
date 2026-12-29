<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Bloque l'accès à un élément d'une autre boutique. L'admin accède à toutes les boutiques. */
    protected function authorizeBranch(int|string|null $branchId): void
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'admin' || ($branchId !== null && (int) $branchId === (int) $user->branch_id),
            403,
            "Cet élément n'appartient pas à votre boutique."
        );
    }
}
