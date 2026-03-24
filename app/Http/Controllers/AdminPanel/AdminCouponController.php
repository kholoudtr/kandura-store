<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCouponRequest;
use App\Http\Requests\UpdateCouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;

class AdminCouponController extends Controller
{
     public function index()
    {
          $coupons = auth()->user()->hasRole('super_admin')
        ? Coupon::withTrashed()->latest()->paginate(10)
        : Coupon::latest()->paginate(10);
        return view('admin.ListCoupon',compact('coupons'));
    }

    public function create()
    {
        return view('admin.CreateCoupon');
    }

    public function store(StoreCouponRequest $request)
    {
        Coupon::create([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'amount' => $request->amount,
            'usage_limit' => $request->usage_limit,
            'usage_count' => 0,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.EditCoupon',compact('coupon'));
    }

    public function update(Coupon $coupon ,UpdateCouponRequest $request)
    {
        $date = $request->validated();
        $coupon->update($date);
        return redirect()->route('admin.coupons.index');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index');
    }

    public function restore($id)
{
    $coupon = Coupon::withTrashed()->findOrFail($id);
    $coupon->restore();
    return redirect()->route('admin.coupons.index');
}

public function forceDelete($id)
{
    $coupon = Coupon::withTrashed()->findOrFail($id);
    $coupon->forceDelete();
    return redirect()->route('admin.coupons.index');
}



}
