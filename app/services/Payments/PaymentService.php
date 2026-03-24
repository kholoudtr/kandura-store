<?php
namespace App\Services\Payments;

use App\Models\Order;

class PaymentService
{
    protected PaymentStrategyInterface $strategy;

    public function __construct(PaymentStrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function pay(Order $order)
    {
        return $this->strategy->pay($order);
    }
}
