<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use App\Mail\ProductCreatedMail;
use Illuminate\Support\Facades\Mail;

class SendProductCreatedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(ProductCreated $event): void
    {
        $user = auth()->user();

        if ($user) {
            Mail::to($user->email)->send(new ProductCreatedMail($event->product));
        }
    }
}
