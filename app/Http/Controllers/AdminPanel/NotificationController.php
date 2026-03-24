<?php

namespace App\Http\Controllers\AdminPanel;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
   public function index()
{
    $userId = auth()->id();

    $rawNotifications = DB::table('notifications')
        ->where('notifiable_id', $userId)
        ->orderBy('created_at', 'desc')
        ->paginate(15);

    $notifications = $rawNotifications->setCollection(
        $rawNotifications->getCollection()->map(function ($item) {
            $notification = new \App\Models\Notification((array) $item);
            $notification->id = $item->id;
            $notification->data = json_decode($item->data, true);
            $notification->created_at = \Carbon\Carbon::parse($item->created_at);
            return $notification;
        })
    );

    return view('admin.notification.designCreated', compact('notifications'));
}


public function handleRedirect($id)
{
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();

    $data = $notification->data;
    $event = strtolower($data['event'] ?? '');

    if (str_contains($event, 'order')) {
        return redirect()->route('admin.orders.show', $data['order_id']);
    }

    if (str_contains($event, 'design')) {
        return redirect()->route('admin.designs.index',$data['design_id']);
    }

    return redirect()->route('admin.notifications');
}
}
