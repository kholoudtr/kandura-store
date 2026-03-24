<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Order $order ,Request $request)
    {
        if($order->user_id !== auth()->id()){
            abort(403,'Unauthorized');
        }
        if($order->status !== 'paid'){
             return response()->json([
                'message' => 'You can review only paid orders'
            ], 422);
        }
        if($order->review){
             return response()->json([
                'message' => 'Order already reviewed'
            ], 422);
        }
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $review = Review::create([
        'user_id' => auth()->id(),
        'order_id' => $order->id,
        'rating' => $data['rating'],
        'comment' => $data['comment'] ?? null,
    ]);

    $review->refresh();

    event(new \App\Events\ReviewCreated($review));
    return response()->json([
        'message' => 'Review submitted successfully',
        'review' => $review // الآن سيظهر حقل status: pending
    ]);
    }

    public function get(Request $request)
{
    // المستخدم يرى تقييماته هو فقط (بكل حالاتها: pending, approved, rejected)
    $reviews = Review::where('user_id', auth()->id())->latest()->get();
    return response()->json(['status' => true, 'data' => $reviews]);
}

    public function getApprovedReviews()
{
    // عرض التقييمات التي وافق عليها الأدمن فقط للعامة
    $reviews = Review::where('status', 'approved')
        ->with('user:id,name') // لإظهار اسم صاحب التقييم
        ->latest()
        ->get();

    return response()->json([
        'status' => true,
        'data' => $reviews
    ]);
}
}
