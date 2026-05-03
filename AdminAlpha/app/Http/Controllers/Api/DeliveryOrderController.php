<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;
use App\Models\DeliveryBoy;
use App\Http\Controllers\Controller;
use App\Mail\DeliveryBoyAssignedMail;
use App\Mail\OrderOutForDeliveryMail;

class DeliveryOrderController extends Controller
{
    public function acceptOrder(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer'
        ]);

        $deliveryBoyId = auth()->id(); // delivery boy logged in

        DB::beginTransaction();

        try {
            // Lock order row (race condition safe)
            $order = Order::where('id', $request->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order not found'
                ], 404);
            }

            // Already accepted
            if (!is_null($order->delivery_boy_id)) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order already accepted by another delivery boy'
                ], 409);
            }

            // Accept order
            $order->delivery_boy_id = $deliveryBoyId;
            $order->order_status = 'pickup';
            $order->save();

            DB::commit();

            // Send email to user
            $order->load('user');
            $deliveryBoy = DeliveryBoy::find($deliveryBoyId);

            Mail::to($order->user->email)
                ->send(new DeliveryBoyAssignedMail($order, $deliveryBoy));

            return response()->json([
                'flag' => 1,
                'message' => 'Order accepted successfully',
                'order_status' => 'pickup'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'flag' => 0,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function outForDelivery(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer'
        ]);

        $deliveryBoyId = auth()->id();

        DB::beginTransaction();

        try {
            // Lock order row
            $order = Order::where('id', $request->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order not found'
                ], 404);
            }

            // Not your order
            if ($order->delivery_boy_id != $deliveryBoyId) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            // Wrong status
            if ($order->order_status !== 'pickup') {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order is not ready for delivery'
                ], 409);
            }

            // Update status
            $order->order_status = 'out_for_delivery';
            $order->save();

            DB::commit();

            // Send email (DIRECT – no queue)
            $order->load('user');
            $deliveryBoy = DeliveryBoy::find($deliveryBoyId);

            Mail::to($order->user->email)
                ->send(new OrderOutForDeliveryMail($order, $deliveryBoy));

            return response()->json([
                'flag' => 1,
                'message' => 'Order is out for delivery'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'flag' => 0,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    public function sendDeliveryOtp(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer'
        ]);

        $deliveryBoyId = auth()->id();

        DB::beginTransaction();

        try {
            $order = Order::with('user')
                ->where('id', $request->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order not found'
                ], 404);
            }

            // Not your order
            if ($order->delivery_boy_id != $deliveryBoyId) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            // Invalid status
            if ($order->order_status !== 'out_for_delivery') {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order is not out for delivery'
                ], 409);
            }

            // Old OTP invalidate
            DB::table('order_delivery_otps')
                ->where('order_id', $order->id)
                ->where('is_used', 0)
                ->update(['is_used' => 1]);

            // Generate OTP
            $otp = rand(100000, 999999);

            DB::table('order_delivery_otps')->insert([
                'order_id' => $order->id,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(2),
                'is_used' => 0,
                'created_at' => now()
            ]);

            DB::commit();

            // ✉️ Send Email (NO QUEUE)
            Mail::to($order->user->email)
                ->send(new \App\Mail\DeliveryOtpMail($order, $otp));

            return response()->json([
                'flag' => 1,
                'message' => 'OTP sent to user email'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'flag' => 0,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    public function verifyOtpAndDeliver(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'otp' => 'required|string'
        ]);

        $deliveryBoyId = auth()->id();

        DB::beginTransaction();

        try {
            $order = Order::where('id', $request->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order not found'
                ], 404);
            }

            // Not your order
            if ($order->delivery_boy_id != $deliveryBoyId) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            // Invalid status
            if ($order->order_status !== 'out_for_delivery') {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Order is not out for delivery'
                ], 409);
            }

            // Get valid OTP
            $otpRow = DB::table('order_delivery_otps')
                ->where('order_id', $order->id)
                ->where('otp', $request->otp)
                ->where('is_used', 0)
                ->where('expires_at', '>=', now())
                ->lockForUpdate()
                ->first();

            if (!$otpRow) {
                DB::rollBack();
                return response()->json([
                    'flag' => 0,
                    'message' => 'Invalid or expired OTP'
                ], 422);
            }

            // Mark OTP used
            DB::table('order_delivery_otps')
                ->where('id', $otpRow->id)
                ->update(['is_used' => 1]);

            // Order delivered
            $order->order_status = 'delivered';
            $order->delivered_at = now();

            // COD auto paid
            if ($order->payment_method === 'cod') {
                $order->payment_status = 'paid';
            }

            $order->save();

            DB::commit();

            return response()->json([
                'flag' => 1,
                'message' => 'Order delivered successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'flag' => 0,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
