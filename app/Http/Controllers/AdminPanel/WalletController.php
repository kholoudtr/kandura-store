<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\User;
use Illuminate\Http\Request;
use App\services\WalletService;
use App\Http\Controllers\Controller;
use App\Http\Requests\WalletRequest;
use Illuminate\Support\Facades\Redirect;

class WalletController extends Controller
{
    protected $service;

    public function __construct(WalletService $service)
    {
        $this->service = $service;
    }

    public function create(User $user)
    {
        return view('admin.createWallet',compact('user'));
    }

    public function add(WalletRequest $request, User $user)
    {
        $this->service->addBalance($user ,$request->balance);
        return redirect()->route('admin_dashboard')->with('success', 'تم تحديث رصيد المحفظة بنجاح.');
    }

    public function withdrawForm(User $user)
{
    return view('admin.WalleWithdraw', compact('user'));
}

public function processWithdraw(Request $request, User $user)
{
    $request->validate([
        'amount' => 'required|numeric|min:0.01|max:' . ($user->wallet->balance ?? 0),
    ]);

    $user->wallet->decrement('balance', $request->amount);

    return redirect()->route('admin_dashboard')->with('success', 'Amount withdrawn successfully!');
}
}
