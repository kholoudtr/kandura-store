<?php

namespace App\services;

use Log;
use Exception;
use App\Models\Order;
use App\Models\Design;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log as FacadesLog;

class OrderService
{
    protected CouponService $couponService;
    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    public function create($user, array $data): array
    { {
            $result = DB::transaction(function () use ($user, $data) {

                $order = Order::create([
                    'user_id'        => $user->id,
                    'address_id'     => $data['address_id'],
                    'payment_method' => $data['payment_method'],
                    'status'         => 'pending',
                    'total_price'    => 0,
                ]);

                $totalPrice = 0;

                foreach ($data['items'] as $item) {
                    $design = Design::findOrFail($item['design_id']);
                    $basePrice = $design->price;

                    $orderItem = OrderItem::create([
                        'order_id'  => $order->id,
                        'design_id' => $design->id,
                        'quantity'  => $item['quantity'],
                        'price'     => $basePrice,
                    ]);

                    if (!empty($item['options'])) {
                        foreach ($item['options'] as $opt) {
                            $orderItem->designOptions()->attach($opt['id']);
                        }
                    }

                    if (!empty($item['measurements'])) {
                        $measurementIds = collect($item['measurements'])->pluck('id')->toArray();
                        $orderItem->measurements()->attach($measurementIds);
                    }

                    $totalPrice += $basePrice * $item['quantity'];
                }

                $order->update(['total_price' => $totalPrice]);

                $couponData = null;
                if (!empty($data['coupon_code'])) {
                    $couponData = $this->couponService->apply(
                        $data['coupon_code'],
                        $order,
                        $user
                    );

                    $order->update([
                        'total_price' => $couponData['final_total']
                    ]);
                }
                FacadesLog::info('Order Created Event Fired for Order: ' . $order->id);
                event(new OrderCreated($order));

                return [
                    'order' => $order->load(['items.designOptions', 'items.measurements']),
                    'coupon' => $couponData
                ];
            });


            return $result;
        }
    }

    public function getUserOrders()
{
    return Order::where('user_id', auth()->id())
        ->with(['items.design', 'transactions'])
        ->latest()
        ->get();
}
}
