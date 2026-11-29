<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Facture d'avoir générée lors de l'annulation d'une facture. */
class CreditNote extends Model
{
    protected $fillable = [
        'number', 'invoice_id', 'sale_id', 'branch_id', 'user_id', 'client_id',
        'amount', 'payment_method', 'reason', 'restocked',
    ];

    protected $casts = [
        'amount'    => 'decimal:2',
        'restocked' => 'boolean',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class)->withoutGlobalScope('notCancelled');
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class)->withoutGlobalScope('notCancelled');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
