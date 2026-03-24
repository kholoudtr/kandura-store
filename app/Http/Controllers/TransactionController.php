<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\Payments\PaymentService;
use App\Services\Payments\StripePaymentStrategy;
use App\Services\Payments\WalletPaymentStrategy;
use App\services\TransactionService;

class TransactionController extends Controller
{
    protected $service;
    public function __construct(TransactionService $service)
    {
        $this->service = $service;
    }
    public function payWithWallet($orderId)
{
    $order = Order::findOrFail($orderId);
    $paymentService = new PaymentService(new WalletPaymentStrategy());

    try {
        $paymentService->pay($order);
        return response()->json([
            'message' => 'تم دفع الطلب بنجاح باستخدام المحفظة',
            'order_status' => $order->status,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 400);
    }
}

  public function payWithStripe(Order $order)
{
     $transactionService = new TransactionService();
        $transactionService->createForOrder($order);

        $paymentService = new PaymentService(new StripePaymentStrategy());
        $session = $paymentService->pay($order);

        return response()->json([
            'message' => 'سيتم توجيهك لصفحة الدفع',
            'payment_url' => $session->url,
        ]);
}

public function index()
{
    $transactions = $this->service->getUserTransactions();
    return response()->json([
        'status' => true,
        'data' => $transactions
    ]);
}



}
