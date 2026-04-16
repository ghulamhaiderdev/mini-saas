<?php

namespace App\Services;

use App\Events\OrderPlaced;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new order with line items, variations, and addons.
     */
    public function createOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $user = auth()->user();
            $merchantId = $user->merchant_id;

            // 1. Create the base order
            $order = Order::create([
                'merchant_id' => $merchantId,
                'user_id' => $user->id,
                'total' => 0,
            ]);

            $grandTotal = 0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                $itemPrice = $product->price;
                $variationName = null;
                $variationPrice = 0;

                if (!empty($itemData['variation_id'])) {
                    $variation = ProductVariation::where('product_id', $product->id)
                        ->findOrFail($itemData['variation_id']);


                    $itemPrice = $variation->price;
                    $variationName = $variation->name;
                    $variationPrice = $variation->price;
                }

                $orderItem = $order->items()->create([
                    'product_id' => $product->id,
                    'price' => $itemPrice,
                    'quantity' => $itemData['quantity'],
                ]);

                $itemSubtotal = $itemPrice;

                // Handle Variation record
                if ($variationName) {
                    $orderItem->variations()->create([
                        'name' => $variationName,
                        'price' => $variationPrice,
                    ]);
                }

                // Handle Addons
                if (!empty($itemData['addon_ids'])) {
                    $addons = ProductAddon::where('product_id', $product->id)
                        ->whereIn('id', $itemData['addon_ids'])
                        ->get();

                    foreach ($addons as $addon) {
                        $orderItem->addons()->create([
                            'name' => $addon->name,
                            'price' => $addon->price,
                        ]);
                        $itemSubtotal += $addon->price;
                    }
                }

                $grandTotal += ($itemSubtotal * $itemData['quantity']);
            }

            // Update order total
            $order->update(['total' => $grandTotal]);

            // Dispatch event
            event(new OrderPlaced($order));

            return $order->load(['items.product', 'items.variations', 'items.addons']);
        });
    }

    /**
     * Get all orders for the current merchant.
     */
    public function getAllOrders()
    {
        return Order::with(['items.product', 'user'])->latest()->get();
    }
}
