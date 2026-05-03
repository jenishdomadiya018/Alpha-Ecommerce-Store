<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Order;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    // Get products of an order for feedback
    public function productsFromOrder($orderId, Request $request)
    {
        $userId = $request->user()->id;

        $order = Order::with('orderItems.product')
            ->where('id', $orderId)
            ->where('user_id', $userId)
            ->first();

        if (!$order) {
            return response()->json([
                'flag' => 0,
                'message' => 'Order not found'
            ], 404);
        }

        $products = $order->orderItems->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_image' => $item->product->image
            ];
        });

        return response()->json([
            'flag' => 1,
            'data' => $products
        ]);
    }


    // Submit a review
    public function submitReview(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'overall_rating' => 'required|integer|min:1|max:5',
            'review_title' => 'required|string|max:255',
            'review_text' => 'required|string',
            'reviewer_name' => 'required|string|max:100',
        ]);

        // Check if the product belongs to the order
        $orderItem = \App\Models\OrderItem::where('order_id', $request->order_id)
            ->where('product_id', $request->product_id)
            ->first();

        if (!$orderItem) {
            return response()->json([
                'flag' => 0,
                'message' => 'Selected product does not belong to this order'
            ], 400);
        }

        // Save review
        Review::create([
            'user_id' => $request->user()->id,
            'order_id' => $request->order_id,
            'product_id' => $request->product_id,
            'overall_rating' => $request->overall_rating,
            'review_title' => $request->review_title,
            'review_text' => $request->review_text,
            'reviewer_name' => $request->reviewer_name,
        ]);

        return response()->json([
            'flag' => 1,
            'message' => 'Review submitted successfully'
        ]);
    }


    // Get last 3 recent reviews

    public function recentReviews(Request $request)
    {
        $reviews = \App\Models\Review::with([
            'product:id,name,image',
            'user:id,first_name,last_name'
        ])
            ->orderBy('created_at', 'desc') // latest first
            ->get(); // 👈 saare reviews

        if ($reviews->isEmpty()) {
            return response()->json([
                'flag' => 0,
                'message' => 'No reviews found'
            ], 404);
        }

        $data = $reviews->map(function ($review) {
            return [
                'review_id' => $review->id,
                'product_id' => $review->product_id,
                'product_name' => $review->product->name ?? '',
                'product_image' => $review->product->image ?? '',
                'user_name' => trim(($review->user->first_name ?? '') . ' ' . ($review->user->last_name ?? '')),
                'overall_rating' => $review->overall_rating,
                'review_title' => $review->review_title,
                'review_text' => $review->review_text,
                'reviewer_name' => $review->reviewer_name,
                'created_at' => $review->created_at->format('d M Y'),
            ];
        });

        return response()->json([
            'flag' => 1,
            'total_reviews' => $data->count(),
            'data' => $data
        ], 200);
    }

    public function productReviews(Request $request)
    {
        $productId = $request->query('product_id');

        if (!$productId) {
            return response()->json([
                'flag' => 0,
                'message' => 'product_id is required'
            ], 400);
        }

        $reviews = \App\Models\Review::with([
            'product:id,name,image',
            'user:id,first_name,last_name'
        ])
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($reviews->isEmpty()) {
            return response()->json([
                'flag' => 0,
                'message' => 'No reviews found for this product'
            ], 404);
        }

        $data = $reviews->map(function ($review) {
            return [
                'review_id' => $review->id,
                'product_id' => $review->product_id,
                'product_name' => optional($review->product)->name,
                'product_image' => optional($review->product)->image,
                'user_name' => trim(
                    optional($review->user)->first_name . ' ' .
                    optional($review->user)->last_name
                ),
                'overall_rating' => $review->overall_rating,
                'review_title' => $review->review_title,
                'review_text' => $review->review_text,
                'reviewer_name' => $review->reviewer_name,
                'created_at' => $review->created_at?->format('d M Y'),
            ];
        });

        return response()->json([
            'flag' => 1,
            'total_reviews' => $data->count(),
            'data' => $data
        ], 200);
    }


}
