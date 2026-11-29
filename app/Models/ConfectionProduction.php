<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Historique du stock de confections (fabrication, vente, retour, perte). */
class ConfectionProduction extends Model
{
    protected $fillable = ['confection_id', 'branch_id', 'user_id', 'quantity', 'reason'];

    public function confection()
    {
        return $this->belongsTo(Confection::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
