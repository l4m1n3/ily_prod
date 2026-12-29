<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Confection extends Model
{

    protected $fillable = [
        'name',
        'description',
        'making_price',
        'stock_quantity',
        'branch_id',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'confection_products')
            ->withPivot('quantity')
            ->withTimestamps();
    }
    public function saleConfections()
    {
        return $this->hasMany(SaleConfection::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    /**
     * Prix total = making_price + somme(prix_produit × quantité)
     */
    public function getTotalPriceAttribute(): float
    {
        $productsTotal = $this->products->sum(fn($p) => $p->price * $p->pivot->quantity);
        return $this->making_price + $productsTotal;
    }

    /** Forme attendue par le catalogue du point de vente (JavaScript). */
    public function toPosItem(): array
    {
        return [
            'id'          => 'c' . $this->id,
            'name'        => $this->name,
            'type'        => 'confection',
            'price'       => (float) $this->total_price,
            'stock'       => (int) $this->stock_quantity + $this->makeableFromComponents(),
            'ready'       => (int) $this->stock_quantity,
            'dbId'        => $this->id,
            'composition' => $this->products->map(fn ($p) => [
                'name' => $p->name,
                'qty'  => $p->pivot->quantity,
            ])->toArray(),
        ];
    }

    public function productions()
    {
        return $this->hasMany(ConfectionProduction::class);
    }

    /** Nombre de confections fabricables avec le stock actuel des composants. */
    public function makeableFromComponents(): int
    {
        if ($this->products->isEmpty()) {
            return 0;
        }

        return (int) $this->products
            ->map(fn ($p) => $p->pivot->quantity > 0 ? intdiv(max(0, $p->stock_quantity), $p->pivot->quantity) : PHP_INT_MAX)
            ->min();
    }
}
