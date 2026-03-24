<?php
namespace App\Services\Payments;

use App\Events\OrderStatusChanged;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Wallet;
use Exception;

class WalletPaymentStrategy implements PaymentStrategyInterface
{
    public function pay(Order $order): bool
    {
        $user = $order->user;

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0]
        );

        if ($wallet->balance < $order->total_price) {
            throw new Exception('الرصيد في المحفظة غير كافٍ.*');
        }

        $wallet->balance -= $order->total_price;
        $wallet->save();

       Transaction::create([
    'order_id'  => $order->id,
    'wallet_id' => $wallet->id,
    'amount'    => $order->total_price,
    'type'      => 'wallet',
    'status'    => 'completed',
]);

                $oldStatus = $order->status;

        $order->status = 'paid';
        $order->save();
                event(new OrderStatusChanged($order, $oldStatus));

        return true;
    }
}
