<?php

namespace App\Models;

use App\Models\Scopes\MerchantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([MerchantScope::class])]
class Order extends Model
{
    use HasFactory;

    protected $fillable = ['merchant_id', 'user_id', 'total'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The merchant this order belongs to */
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    /** The user (staff/cashier) who created this order */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Line items in this order */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
