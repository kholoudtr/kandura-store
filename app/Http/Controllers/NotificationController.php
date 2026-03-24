<?php

namespace App\Http\Controllers;

use App\Http\Resources\NotificationResource;
use CuyZ\Valinor\Compiler\Native\ReturnNode;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        return NotificationResource::collection($user->notifications()->latest()->get());
    }

    public function orderCreated(Request $request)
    {
        $user = $request->user();
        return NotificationResource::collection($user->notifications()
        ->where('data->event' ,'order created')->latest()->get());
    }

    public function orderStatusChanged(Request $request)
    {
        $user = $request->user();
        return NotificationResource::collection($user->notifications()
        ->where('data->event', 'LIKE', 'order status changed')->latest()->get());
    }


}


