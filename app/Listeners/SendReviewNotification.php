<?php

namespace App\Listeners;

use App\Events\ReviewCreated;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendReviewNotification implements ShouldQueue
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
    public function handle(ReviewCreated $event): void
    {
         $review = $event->review;

        $type = \App\Models\NotificationType::where('event', 'review created')->first();

        if (!$type) return;

        $review->user?->notify(new \App\Notifications\GeneralNotification($type, $review->id));

        $admins = User::where(function ($query) {
            $query->role('super_admin')
                  ->orWhereHas('permissions', function ($q) {
                      $q->where('name', 'send_notifications');
                  });
        })->whereNotNull('fcm_token')->get();

        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\GeneralNotification($type, $review->id));
        }

        \App\services\NotificationService::reviewCreatedPush($review, $type);

}
}
