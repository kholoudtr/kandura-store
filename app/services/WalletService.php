<?php

namespace App\services;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Create a new class instance.
     */
    public function addBalance(User $user ,float $amount)
    {
        return DB::transaction(function() use ($user ,$amount){
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0 ]
            );
            $wallet->balance += $amount;
            $wallet->save();
            return $wallet;

        });
    }
}

