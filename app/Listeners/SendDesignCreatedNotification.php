<?php

namespace App\Listeners;

use App\Events\DesignCreated;
use App\Models\NotificationType;
use App\Models\User;
use App\Notifications\GeneralNotification;
use App\services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use function PHPSTORM_META\type;

class SendDesignCreatedNotification implements ShouldQueue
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
public function handle(DesignCreated $event): void
{
//    $design = $event->design;
//     $type = NotificationType::where('event', 'design created')->first();
//     if (!$type) return;

//     // جلب السوبر أدمن + أي شخص لديه صلاحية إرسال الإشعارات
//     $admins = User::where(function($q){
//         $q->whereHas('roles', fn($q2) => $q2->where('name', 'super_admin'))
//           ->orWhereHas('permissions', fn($q3) => $q3->where('name', 'send_notifications'));
//     })->get();

//     foreach ($admins as $admin) {
//         $admin->notify(new GeneralNotification($type, $design->id));
//     }

//     NotificationService::designCreated($design);
$design = $event->design;

    $type = \App\Models\NotificationType::where('event', 'design created')->first();

    if (!$type) {
        \Illuminate\Support\Facades\Log::error("Notification type 'design created' not found for Design #{$design->id}");
        return;
    }

    $admins = \App\services\NotificationService::getAdminsForNotification();

    foreach ($admins as $admin) {
        $admin->notify(new \App\Notifications\GeneralNotification($type, $design->id));

        try {
            if ($admin->fcm_token) {
                $messaging = \Kreait\Laravel\Firebase\Facades\Firebase::messaging();
                $message = \Kreait\Firebase\Messaging\CloudMessage::withTarget('token', $admin->fcm_token)
                    ->withNotification(\Kreait\Firebase\Messaging\Notification::create('New Design', 'Design #'.$design->id))
                    ->withData(['type' => 'design_created', 'design_id' => (string)$design->id]);
                $messaging->send($message);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("FCM Error in Queue: " . $e->getMessage());
        }
    }

}
}
