<?php

namespace App\Http\Controllers;

use Stripe\Webhook;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\services\TransactionService;
use Illuminate\Support\Facades\Log;

use function Illuminate\Log\log;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
               $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature');
        $secret = config('stripe.webhook_secret');
        $event = null;

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig,
                $secret
            );
        } catch (\Throwable $e) {
            Log::error('Stripe Webhook Signature Verification Failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid webhook'], 400);
        }

        Log::info('Stripe Webhook received event: ' . $event->type);


        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;
            $orderId = $session->metadata->order_id ?? null;

            Log::info('Stripe Webhook extracted Order ID: ' . $orderId);


            if ($orderId) {
                $order = Order::find($orderId);

                if ($order && $order->status !== 'paid') {

                    Log::info('Stripe Webhook updating Order ID: ' . $orderId . ' status to paid.');

                    $order->update([
                        'status' => 'paid',
                        'payment_method' => 'card'
                    ]);

                    $transaction = Transaction::where('order_id', $orderId)
                                              ->where('status', 'pending')
                                              ->first();

                    if ($transaction) {
                        $transactionService = new TransactionService();
                        $transactionService->complete($transaction);

                        Log::info('Stripe Webhook transaction completed for Order ID: ' . $orderId);

                    } else {
                        Log::warning('Stripe Webhook: Could not find pending transaction for Order ID: ' . $orderId);
                    }
                }
            }
        }

        return response()->json(['status' => 'ok'], 200);

    }
}
