<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    /**
     * Display a listing of orders for the current merchant.
     */
    public function index()
    {
        $orders = $this->orderService.getAllOrders();
        return OrderResource::collection($orders);
    }

    /**
     * Store a newly created order.
     */
    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService.createOrder($request->validated());
        return new OrderResource($order);
    }

    /**
     * Display the specified order.
     */
    public function show($id)
    {
        // We fetch with eager loading to avoid N+1 issues
        $order = \App\Models\Order::with(['items.product', 'items.variations', 'items.addons', 'user'])
            ->findOrFail($id);
            
        return new OrderResource($order);
    }
}
