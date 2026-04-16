<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\LogOrderActivityJob;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\Notification;

class NotifyMerchantOfOrder
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;

        // 1. Notify the merchant's users
        $merchantUsers = \App\Models\User::where('merchant_id', $order->merchant_id)->get();

        if ($merchantUsers->isNotEmpty()) {
            Notification::send($merchantUsers, new OrderPlacedNotification($order));
        }

        // 2. Dispatch queued activity log job
        LogOrderActivityJob::dispatch($order);
    }
}
