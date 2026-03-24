<?php

namespace App\Http\Controllers\AdminPanel;

use App\Events\OrderStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user','paymentTransaction'])->latest()->paginate(10);
        return view('admin.ListOrder', compact('orders'));
    }



    public function show($id)
{
    $order = Order::with(['user', 'items.design', 'paymentTransaction'])->findOrFail($id);

    return view('admin.showOrder', compact('order'));
}



public function updateStatus(Request $request, Order $order, TransactionService $transactionService)
{
    $oldStatus = $order->status;
    $newStatus = $request->status;

    if ($newStatus === 'paid' && $oldStatus !== 'paid') {
        $transactionService->payInCash($order);
    }
    else {
        $order->update(['status' => $newStatus]);

        event(new OrderStatusChanged($order, $oldStatus));
    }

    return redirect()->route('admin.orders.index')->with('success', 'تم تحديث الحالة وإرسال الإشعار بنجاح');
}

}
