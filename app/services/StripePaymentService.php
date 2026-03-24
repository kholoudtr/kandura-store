<?php

namespace App\services;

use Illuminate\Support\Facades\Http;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripePaymentService
{
     public function pay($amount, $currency = "usd", $orderId = null)
    {
        Stripe::setApiKey(config('stripe.secret_key'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => 'Order #' . $orderId,
                    ],
                    'unit_amount' => $amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'https://google.com',
            'cancel_url' => 'https://facebook.com',
            'metadata' => ['order_id' => $orderId],
        ]);

        return $session;
    }
}
