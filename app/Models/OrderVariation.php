<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderVariation extends Model
{
    use HasFactory;

    protected $fillable = ['order_item_id', 'name', 'price'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The order item this variation was applied to */
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
