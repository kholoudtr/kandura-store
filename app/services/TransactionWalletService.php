<?php

namespace App\services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransactionWalletService
{
    /**
     * Create a new class instance.
     */
    public function charge(User $user, float $amount)
{
    return DB::transaction(function () use ($user, $amount) {

        $wallet = $user->wallet()->lockForUpdate()->first();

        if ($wallet->balance < $amount) {
            throw new \Exception('Insufficient balance');
        }

        $wallet->decrement('balance', $amount);

        Transaction::create([
            'amount' => $amount,
            'type'   => 'order',
            'status' => 'completed',
            'wallet_id' => $wallet->id,
        ]);
    });
}

}
