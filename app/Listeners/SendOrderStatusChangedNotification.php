<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Models\NotificationType;
use App\Notifications\GeneralNotification;
use App\services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOrderStatusChangedNotification implements ShouldQueue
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
    public function handle(OrderStatusChanged $event): void
    {
       $order = $event->order;
    $newStatus = $order->status;
    $oldStatus = $event->oldStatus;

    Log::info("Attempting to notify user ID: {$order->user->id}, Order #{$order->id} status changed from {$oldStatus} to {$newStatus}");

    NotificationService::changeOrderStatusDB($order, $newStatus);
    }
}
