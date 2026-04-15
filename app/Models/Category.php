<?php

namespace App\Models;

use App\Models\Scopes\MerchantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([MerchantScope::class])]
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['merchant_id', 'name'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** The merchant that owns this category */
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    /** Products listed under this category */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
