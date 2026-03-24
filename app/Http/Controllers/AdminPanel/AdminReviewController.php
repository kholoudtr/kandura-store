<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminReviewController extends Controller
{

        public function index()
{
    $reviews = Review::with(['user', 'order'])->latest()->paginate(10);

    return view('admin.reviews.index', compact('reviews'));
}



    public function updateStatus(Review $review, $status)
{
    if (!in_array($status, ['approved', 'rejected'])) {
        return back()->with('error', 'Invalid status');
    }

    $review->update(['status' => $status]);

    return redirect()->route('admin.reviews.index')->with('success', "Review has been $status");
}
}
