<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopProductReview;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = ShopProductReview::with('product', 'customer.user')->paginate(10);
        return view('backend.admin.reviews.index', compact('reviews'));
    }

    public function show(ShopProductReview $review)
    {
        $review->load('product', 'customer.user');
        return view('backend.admin.reviews.show', compact('review'));
    }

    public function destroy(ShopProductReview $review)
    {
        $review->delete();
        return redirect()->route('backend.admin.reviews.index')->with('success', 'Xóa đánh giá thành công!');
    }
}
