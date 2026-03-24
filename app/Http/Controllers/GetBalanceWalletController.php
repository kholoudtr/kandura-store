<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GetBalanceWalletController extends Controller
{
    public function getBalance()
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet){
            return response()->json([
                'status' => false,
            'message' => 'Wallet not found',
            'balance' => 0
        ], 404);


        }
        return response()->json([
            'status' => true,
            'wallet_balance' => (float)$wallet->balance ?? 0.00,
            'currency' => '$',
            'last_update' => $wallet->updated_at->diffForHumans()
        ]);
    }

    public function getTransactions()
    {
        $user = auth()->user();
        if(!$user->wallet){
            return response()->json([
            'success' => false,
            'message' => 'Dont have Wallet'
        ], 404);
        }
        $transactions = $user->wallet->transactions()
        ->with('order:id')
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'balance' => $user->wallet->balance,
        'data' => $transactions
    ]);
    }
}
