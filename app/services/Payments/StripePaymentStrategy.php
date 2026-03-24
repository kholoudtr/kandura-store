<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Services\StripePaymentService;

class StripePaymentStrategy implements PaymentStrategyInterface
{
    protected $stripeService;

    public function __construct()
    {
        $this->stripeService = new StripePaymentService();
    }

    public function pay(Order $order):mixed
    {
        $session = $this->stripeService->pay($order->total_price, 'usd', $order->id);

        return $session; 
    }
}
