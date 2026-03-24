<?php

namespace App\services;

use App\Models\Notification;
use App\Models\NotificationType;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;

use Throwable;

class NotificationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

//
    public static function getAdminsForNotification()
    {
            return User::whereHas('roles')
                ->orWhereHas('permissions')
                ->get();
    }


    public static function orderCreatedFun($order)
    {
         $admins = self::getAdminsForNotification();
    if ($admins->isEmpty()) return;

    $type = NotificationType::where('event', 'order created')->first();



        if ($admin->fcm_token && is_string($admin->fcm_token)) {
            try {
                $messaging = Firebase::messaging();
                $message = CloudMessage::withTarget('token', $admin->fcm_token)
                    ->withNotification(
                        FirebaseNotification::create(
                            'New Order Created',
                            'Order #' . $order->id . ' has been created'
                        )
                    )
                    ->withData([
                        'type'     => 'order created',
                        'order_id' => (string) $order->id,
                    ]);

                $messaging->send($message);
            } catch (\Throwable $e) {
                Log::error('FCM Error for Admin ' . $admin->id . ': ' . $e->getMessage());
            }
        } else {
            Log::info("Skipping FCM for Admin {$admin->id} - No token found.");
        }
    }
    }


    public static function designCreated($design)
    {
        $admins = self::getAdminsForNotification();
    if ($admins->isEmpty()) return;

    $type = NotificationType::where('event', 'design created')->first();

    $messaging = Firebase::messaging();

    foreach ($admins as $admin) {
        try {
            $admin->notify(new \App\Notifications\GeneralNotification($type, $design->id));
        } catch (\Throwable $e) {
            Log::error('DB Notification Error (Design): ' . $e->getMessage());
        }

        try {
            if ($admin->fcm_token) {
                $message = CloudMessage::withTarget('token', $admin->fcm_token)
                    ->withNotification(
                        FirebaseNotification::create(
                            'New Design Created',
                            'Design #' . $design->id . ' has been created'
                        )
                    )
                    ->withData([
                        'type'      => 'design created',
                        'design_id' => (string) $design->id,
                    ]);

                $messaging->send($message);
                Log::info("FCM Sent: Design #{$design->id} to admin {$admin->id}");
            }
        } catch (Throwable $e) {
            Log::error('FCM Error (Design): ' . $e->getMessage());
        }
    }
    }


    public static function changeOrderStatusDB($order, string $newStatus)
    {
        $order->status = $newStatus;
        $order->save();

        $type = NotificationType::where('event', 'order status changed')->first();
        if ($type) {
            $order->user->notify(new \App\Notifications\GeneralNotification($type, $order->id));
            Log::info("Notification sent to user {$order->user->id} for Order #{$order->id} status change");
        }
    }


    public static function reviewCreatedPush($review, $type)
    {
        $admins = self::getAdminsForNotification();
        if ($admins->isEmpty()) return;

        $messaging = Firebase::messaging();

        $title = $type->title ?? 'New Review';
        $body  = ($type->body ?? 'A new review has been submitted') . " - Order #{$review->order_id}, Rating: {$review->rating}/5";

        foreach ($admins as $admin) {
            try {
                $message = CloudMessage::withTarget('token', $admin->fcm_token)
                    ->withNotification(FirebaseNotification::create(
                        $title,
                        $body
                    ))
                    ->withData([
                        'type'      => 'review_created',
                        'review_id' => (string)$review->id,
                        'order_id'  => (string)$review->order_id,
                    ]);

                $messaging->send($message);
                Log::info("FCM Sent: Review #{$review->id} to admin {$admin->id}");
            } catch (Throwable $e) {
                Log::error("FCM Review Error: " . $e->getMessage(), [
                    'admin_id' => $admin->id,
                    'review_id' => $review->id,
                ]);
            }
        }
    }
}


