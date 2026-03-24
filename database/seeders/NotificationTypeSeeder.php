<?php

namespace Database\Seeders;

use App\Models\NotificationType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          NotificationType::firstOrCreate(
            ['event' => 'design created'],
            [
                'title' => 'New Design Created',
                'body' => 'A new design has been created by a user. Tap to review it in the design list',
                'action' => '/admin/design',
                'methods' => 'db,push'
            ]
        );

        NotificationType::firstOrCreate(
            ['event' => 'order status changed'],
            [
                'title' => 'Order status updated',
                'body' => 'Your order status has been updated. Tap to view changes.',
                'action' => null,
                'methods' => 'db,push'
            ]
        );

        NotificationType::firstOrCreate(
            ['event' => 'order created'],
            [
                'title' => 'New Order Created',
                'body' => 'A new order has been placed. Tap to view the order details.',
                'action' => 'go to order list',
                'methods' => 'db,push'
            ]
        );

        NotificationType::firstOrCreate(
            ['event' => 'review created'],
            [
                'title' => 'New Review Submitted',
                'body' => 'A user has left a new review. Tap to manage reviews.',
                'action' => 'go to reviews list',
                'methods' => 'db,push' 
            ]
        );

    }
}
