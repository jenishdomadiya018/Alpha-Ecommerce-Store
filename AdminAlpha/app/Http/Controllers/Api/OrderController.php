<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    // PLACE ORDER
    public function placeOrder(Request $request)
    {
        $user = $request->user();
        $userId = $user->id;

        // Validate request
        $request->validate([
            'name' => 'required|string',
            'phone_number' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|in:cod,card',
        ]);

        // Get cart items
        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'flag' => 0,
                'message' => 'Cart is empty'
            ], 400);
        }

        // Calculate subtotal
        $subtotal = $cartItems->sum(function ($item) {
            $price = $item->price ?? ($item->product->price ?? 0);
            return $price * $item->quantity;
        });

        $totalAmount = $subtotal;

        // Order & payment status logic
        if ($request->payment_method === 'cod') {
            $orderStatus = 'confirmed';
            $paymentStatus = 'pending';
            $message = 'Order confirmed with Cash on Delivery';
        } else {
            $orderStatus = 'payment_pending';
            $paymentStatus = 'pending';
            $message = 'Order created, waiting for payment';
        }

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . rand(100000, 999999),
            'user_id' => $userId,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'order_status' => $orderStatus,
            'payment_method' => $request->payment_method,
            'payment_status' => $paymentStatus,
            'subtotal' => $subtotal,
            'total_amount' => $totalAmount,
        ]);

        // Create order items
        foreach ($cartItems as $item) {

            if (!$item->product) {
                continue;
            }

            $price = $item->price ?? $item->product->price;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_image' => $item->product->image,
                'price' => $price,
                'quantity' => $item->quantity,
                'total' => $price * $item->quantity,
            ]);
        }

        // SEND ORDER CONFIRMATION EMAIL (ONLY FOR COD)
        if ($request->payment_method === 'cod' && $order->order_status === 'confirmed') {
            try {
                Mail::to($user->email)->send(new OrderConfirmationMail($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Order Confirmation Email Failed: ' . $e->getMessage());
            }
        }

        // Cart clear ONLY for COD
        if ($request->payment_method === 'cod') {
            Cart::where('user_id', $userId)->delete();
        }

        return response()->json([
            'flag' => 1,
            'message' => $message,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'order_status' => $order->order_status,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'total_amount' => $totalAmount,
        ], 200);
    }


    // ALL ORDERS OF USER
    public function allOrders(Request $request)
    {
        $orders = Order::with('orderItems')
            ->where('user_id', $request->user()->id)
            ->orderBy('id', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'flag' => 0,
                'message' => 'No orders found'
            ], 404);
        }

        return response()->json([
            'flag' => 1,
            'data' => $orders
        ], 200);
    }




    // SINGLE ORDER BY ID
    public function orderById(Request $request, $id)
    {
        $order = Order::with('orderItems')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'flag' => 0,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'flag' => 1,
            'data' => $order
        ], 200);
    }






    public function orderHistory(Request $request)
    {
        $userId = $request->user()->id; // token se user

        $orders = Order::with([
            'orderItems.product:id,name,image'
        ])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10); // pagination

        $data = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'order_id' => $order->order_number,
                'date' => $order->created_at->format('d M Y'),
                'products' => $order->orderItems->map(function ($item) {
                    return [
                        'product_id' => $item->product_id,
                        'name' => $item->product->name ?? '',
                        'image' => $item->product->image ?? '',
                        'qty' => $item->quantity,
                        'price' => $item->price,
                    ];
                }),
                'total' => $order->total_amount,
                'status' => $order->order_status,
            ];
        });

        return response()->json([
            'flag' => 1,
            'message' => 'Order history fetched successfully',
            'data' => $data,
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'last_page' => $orders->lastPage(),
            ]
        ]);
    }
}





