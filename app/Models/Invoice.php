<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    // Invoice.php
    protected $fillable = [
        'sale_id',
        'invoice_number',
        'subtotal',
        'discount_amount',
        'total_amount',
        'issued_at',
        'branch_id',
        'client_id',
        'client_name',
        'client_phone',
        'status',
    ];

    /**
     * Les factures annulées (avoir émis) sont exclues PAR DÉFAUT de toutes
     * les requêtes : chiffre d'affaires, caisse, soldes, rapports…
     * Pour les afficher (listes, historique) : Invoice::withCancelled().
     */
    protected static function booted(): void
    {
        static::addGlobalScope('notCancelled', function (Builder $q) {
            $q->where($q->qualifyColumn('status'), '!=', 'cancelled');
        });
    }

    public static function withCancelled(): Builder
    {
        return static::withoutGlobalScope('notCancelled');
    }

    /** Les URL (/factures/{invoice}/pdf, annulation…) trouvent aussi les factures annulées. */
    public function resolveRouteBinding($value, $field = null)
    {
        return static::withCancelled()->where($field ?? $this->getRouteKeyName(), $value)->firstOrFail();
    }

    public function creditNote()
    {
        return $this->hasOne(CreditNote::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class)->withoutGlobalScope('notCancelled');
    }
    // Scope pratique pour filtrer les factures actives
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}