<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Cart;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function processPayment(Request $request)
    {
        $user = $request->user();
        $userId = $user->id;

        // Validate card details
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'card_number' => 'required|digits:16',
            'expiry_month' => 'required|integer|min:1|max:12',
            'expiry_year' => 'required|integer|min:' . date('Y'),
            'cvv' => 'required|digits:3',
            'name_on_card' => 'required|string'
        ]);

        // Fetch order 
        $order = Order::where('id', $request->order_id)
            ->where('user_id', $userId)
            ->where('payment_method', 'card')
            ->where('order_status', 'payment_pending')
            ->first();

        // Invalid / already processed
        if (!$order) {
            return response()->json([
                'flag' => 0,
                'message' => 'Invalid or already processed order'
            ], 400);
        }

        // ⏱ 2 MINUTE TIMEOUT CHECK (MOST IMPORTANT)
        if ($order->created_at->lt(now()->subMinutes(2))) {

            // Auto cancel order
            $order->update([
                'order_status' => 'cancelled',
                'payment_status' => 'failed'
            ]);

            return response()->json([
                'flag' => 0,
                'message' => 'Payment time expired. Order cancelled.'
            ], 400);
        }

        // Already paid safety
        if ($order->payment_status === 'paid') {
            return response()->json([
                'flag' => 0,
                'message' => 'Payment already completed'
            ], 400);
        }

        // Dummy payment gateway logic 
        $paymentSuccess = true;

        // Generate transaction ID
        $transactionId = 'TXN-' . strtoupper(Str::random(10));

        // Create payment record
        Payment::create([
            'order_id' => $order->id,
            'user_id' => $userId,
            'transaction_id' => $transactionId,
            'amount' => $order->total_amount,
            'payment_method' => 'card',
            'payment_status' => $paymentSuccess ? 'success' : 'failed'
        ]);

        // PAYMENT SUCCESS
        if ($paymentSuccess) {

            // Update order
            $order->update([
                'order_status' => 'confirmed',
                'payment_status' => 'paid'
            ]);

            // Send confirmation mail
            Mail::to($user->email)->send(
                new OrderConfirmationMail($order)
            );

            // Clear cart
            Cart::where('user_id', $userId)->delete();

            return response()->json([
                'flag' => 1,
                'message' => 'Payment successful, order confirmed',
                'transaction_id' => $transactionId,
                'order_id' => $order->id,
                'order_status' => $order->order_status,
                'payment_status' => $order->payment_status
            ], 200);
        }

        // PAYMENT FAILED
        $order->update([
            'payment_status' => 'failed'
        ]);

        return response()->json([
            'flag' => 0,
            'message' => 'Payment failed'
        ], 400);
    }
}
