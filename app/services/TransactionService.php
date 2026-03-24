<?php

namespace App\services;

use App\Events\OrderStatusChanged;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\Request;

class TransactionService
{
    /**
     * Create a new class instance.
     */
    public function create(array $data)
    {
        return Transaction::create([
            'amount' => $data['amount'],
            'type' => $data['type'],
            'status' => 'pending',
            'wallet_id' => $data['wallet_id'] ?? null,
            'order_id' => $data['order_id'] ?? null
        ]);
    }

    public function createForWallet(Wallet $wallet, float $amount): Transaction
    {
        return Transaction::create([
            'amount'    => $amount,
            'type'      => 'wallet',
            'wallet_id' => $wallet->id,
            'status'    => 'pending',
        ]);
    }

    public function createForOrder(Order $order): Transaction
    {
        $status = $order->payment_method === 'wallet' ? 'completed' : 'pending';

        return Transaction::create([
            'amount'   => $order->total_price,
            'type'     => 'order',
            'order_id' => $order->id,
            'status'   => $status,
        ]);
    }

    public function complete(Transaction $transaction): void
    {
        $transaction->update([
            'status' => 'completed',
        ]);

        if ($transaction->order) {
            $oldStatus = $transaction->order->status;
            $transaction->order->update([
                'status' => 'paid'
            ]);
            event(new OrderStatusChanged($transaction->order, $oldStatus));
        }
    }

    public function cancel(Transaction $transaction): void
    {
        $transaction->update([
            'status' => 'cancelled',
        ]);
    }




    public function payInCash(Order $order): void
    {
        \App\Models\Transaction::updateOrCreate(
            ['order_id' => $order->id, 'type' => 'order'],
            [
                'amount' => $order->total_price,
                'status' => 'completed',
                'type'   => 'order'
            ]
        );

        $oldStatus = $order->status;
        $order->update(['status' => 'paid']);

        event(new \App\Events\OrderStatusChanged($order, $oldStatus));
    }


    public function getUserTransactions()
{
    return Transaction::where('user_id', auth()->id())
        ->latest()
        ->get();
}

}
