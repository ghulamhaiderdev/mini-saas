<?php

namespace App\Models;

use App\Models\Scopes\MerchantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ScopedBy([MerchantScope::class])]
class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['merchant_id', 'category_id', 'name', 'price'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The merchant that owns this product */
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    /** The category this product belongs to */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Size/type variations of this product */
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    /** Add-ons available for this product */
    public function addons()
    {
        return $this->hasMany(ProductAddon::class);
    }
}
