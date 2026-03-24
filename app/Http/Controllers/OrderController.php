<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $service;
    public function __construct(OrderService $service)
    {
        $this->service = $service;
    }

    public function store(StoreOrderRequest $request)
    {
        $result = $this->service->create(
            $request->user(),
            $request->validated()
        );

        $orderResource = new OrderResource($result['order']);

        $orderData = $orderResource->toArray($request);

        if ($result['coupon']) {
             $orderData['coupon_details'] = $result['coupon'];
        }

        return $this->success($orderData);

    }

    public function index()
{
    $orders = $this->service->getUserOrders();
    return response()->json([
        'status' => true,
        'data' => $orders
    ]);
}
}
