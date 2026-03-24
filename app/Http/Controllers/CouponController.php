<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\services\CouponService;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ApplyCouponRequest;
use App\Models\Order;
use Exception;

class CouponController extends Controller
{
    protected $service;
    public function __construct(CouponService $service)
    {
        $this->service = $service;
    }

    public function apply(ApplyCouponRequest $request)
    {
        $user = Auth::user();
        $order = Order::findOrFail($request->order_id);
        try{
            $result = $this->service->apply($request->coupon_code, $order, $user);
             return response()->json([
                'success' => true,
                'message' => 'Coupon applied successfully.',
                'data'    => $result
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }


    }
}
