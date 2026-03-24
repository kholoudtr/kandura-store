<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use App\Models\NotificationType;
use App\Models\User;
use App\Notifications\GeneralNotification;
use App\services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderCreatedNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
{
     $order = $event->order;

    $type = NotificationType::where('event', 'order created')->first();
    if (!$type) {
        Log::error("Notification type 'order created' not found in DB.");
        return;
    }

    if ($order->user) {
        $order->user->notify(new GeneralNotification($type, $order->id));
    }

    NotificationService::orderCreatedFun($order);
}
}
