<?php

namespace App\Services;

use App\Models\Product;
use App\Events\ProductCreated;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductService
{
    /**
     * Get all products for the current merchant with relations.
     */
    public function getAllProducts(): \Illuminate\Support\Collection
    {
        $merchantId = auth()->user()->merchant_id;

        return \Illuminate\Support\Facades\Cache::remember(
            "merchant_{$merchantId}_products",
            now()->addMinutes(10),
            fn() => Product::with(['category', 'variations', 'addons'])->get()
        );
    }

    /**
     * Create a new product with optional variations and add-ons.
     */
    public function createProduct(array $data): Product
    {
        $merchantId = auth()->user()->merchant_id;

        if (!$merchantId) {
            abort(403, 'Your account is not associated with a merchant.');
        }

        return DB::transaction(function () use ($data, $merchantId) {
            // 1. Create the base product
            $product = Product::create([
                'merchant_id' => $merchantId,
                'category_id' => $data['category_id'],
                'name'        => $data['name'],
                'price'       => $data['price'],
            ]);

            // 2. Handle Variations
            if (!empty($data['variations'])) {
                $product->variations()->createMany($data['variations']);
            }

            // 3. Handle Add-ons
            if (!empty($data['addons'])) {
                $product->addons()->createMany($data['addons']);
            }

            $product = $product->load(['category', 'variations', 'addons']);

            event(new ProductCreated($product));

            return $product;
        });
    }
}
