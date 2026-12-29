<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Product extends Model
{

    protected $fillable = ['name', 'description', 'price', 'purchase_price', 'stock_quantity', 'alert_threshold', 'branch_id'];
    
    /**
     * Prix d'achat de chaque produit d'une boutique, par id : celui de la fiche produit,
     * à défaut celui de la dernière commande reçue (fiches jamais renseignées), sinon null.
     *
     * @param  Collection<int, Product>  $products
     * @return Collection<int, float|null>
     */
    public static function purchasePrices(Collection $products, ?int $branchId): Collection
    {
        $lastReceived = DB::table('purchase_order_items as poi')
            ->join('purchase_orders as po', 'poi.purchase_order_id', '=', 'po.id')
            ->where('po.branch_id', $branchId)
            ->where('po.status', 'received')
            ->select('poi.product_id', 'poi.purchase_price')
            ->orderByDesc('po.received_at')
            ->get()
            ->unique('product_id')
            ->pluck('purchase_price', 'product_id');

        return $products->mapWithKeys(function (Product $p) use ($lastReceived) {
            $price = $p->purchase_price ?? $lastReceived[$p->id] ?? null;

            return [$p->id => $price !== null ? (float) $price : null];
        });
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function confections()
    {
        return $this->belongsToMany(Confection::class, 'confection_products')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
