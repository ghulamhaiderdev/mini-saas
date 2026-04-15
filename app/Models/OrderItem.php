<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'product_id', 'price', 'quantity'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The order this item belongs to */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /** The product that was ordered */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Variations chosen for this order item */
    public function variations()
    {
        return $this->hasMany(OrderVariation::class);
    }

    /** Add-ons chosen for this order item */
    public function addons()
    {
        return $this->hasMany(OrderAddon::class);
    }
}
