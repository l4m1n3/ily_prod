<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceSchedule extends Model
{
    protected $fillable = [
        'service_id',
        'sale_id',
        'branch_id',
        'client_name',
        'contact_number',
        'address',
        'scheduled_date',
        'scheduled_time',
        'status',
        'notes',
    ];

    /**
     * Boutique : celle de la vente associée, sinon celle de l'utilisateur qui crée.
     * Une prestation créée par un admin sans vente reste sans boutique (visible par toutes).
     */
    protected static function booted(): void
    {
        static::saving(function (self $schedule) {
            if ($schedule->sale_id && ($schedule->isDirty('sale_id') || ! $schedule->branch_id)) {
                $schedule->branch_id = Sale::withCancelled()->whereKey($schedule->sale_id)->value('branch_id');
            }
            $user = auth()->user();
            if (! $schedule->exists && ! $schedule->branch_id && $user && $user->role !== 'admin') {
                $schedule->branch_id = $user->branch_id;
            }
        });
    }

    /** Prestations de la boutique de l'utilisateur, plus celles sans boutique. Tout pour l'admin. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->role === 'admin'
            ? $query
            : $query->where(fn ($q) => $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id'));
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}