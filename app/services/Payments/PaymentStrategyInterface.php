<?php
namespace App\Services\Payments;

use App\Models\Order;

interface PaymentStrategyInterface
{
    public function pay(Order $order): mixed;
}
