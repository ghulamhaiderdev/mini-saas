<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** Users who belong to this merchant */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /** Menu categories owned by this merchant */
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    /** Products owned by this merchant */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /** Orders placed under this merchant */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
