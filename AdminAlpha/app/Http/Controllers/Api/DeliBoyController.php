<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\DeliveryBoy;
use Laravel\Sanctum\PersonalAccessToken;
use Carbon\Carbon;
use App\Models\Order;

class DeliBoyController extends Controller
{


    public function profile(Request $request)
    {
        $deliveryBoy = $request->user(); // logged-in delivery boy

        // Current token ka last_used_at
        $token = $deliveryBoy->currentAccessToken();

        return response()->json([
            'flag' => 1,
            'data' => [
                'id' => $deliveryBoy->id,
                'name' => $deliveryBoy->name,
                'number' => $deliveryBoy->mobile,
                'email' => $deliveryBoy->email,
                'vehicle_type' => $deliveryBoy->vehicle_type,
                'license_number' => $deliveryBoy->license_number,
                'created_at' => $deliveryBoy->created_at,
                'last_login_at' => $token ? $token->last_used_at : null,
            ]
        ], 200);
    }

    // DELIVERY BOY LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $deliveryBoy = DeliveryBoy::where('email', $request->email)->first();

        if (
            !$deliveryBoy ||
            !Hash::check($request->password, $deliveryBoy->password)
        ) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Invalid email or password'
            ], 401);
        }

        // Old tokens delete
        $deliveryBoy->tokens()->delete();

        // Create new token
        $token = $deliveryBoy->createToken('deliveryboy_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Login successful',
            'token' => $token,
            'data' => [
                'id' => $deliveryBoy->id,
                'name' => $deliveryBoy->name,
                'is_available' => $deliveryBoy->is_available
            ]
        ], 200);
    }


    //  DELIVERY BOY LOGOUT
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Logged out successfully'
        ], 200);
    }


    // CHANGE PASSWORD
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $deliveryBoy = $request->user(); // logged-in delivery boy

        // Old password check
        if (!Hash::check($request->old_password, $deliveryBoy->password)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Old password is incorrect. Please enter valid old password.'
            ], 422);
        }

        // Update password
        $deliveryBoy->password = Hash::make($request->password);
        $deliveryBoy->save();

        // Revoke all tokens (recommended)
        $deliveryBoy->tokens()->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Password changed successfully. Please login again.'
        ], 200);
    }


    public function editProfile(Request $request)
    {
        $deliveryBoy = $request->user();

        if (!$deliveryBoy) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Unauthorized'
            ], 401);
        }

        $request->validate([
            'name' => 'sometimes|string|max:100',
            'mobile' => 'sometimes|digits:10|unique:delivery_boys,mobile,' . $deliveryBoy->id,
            'email' => 'sometimes|email|unique:delivery_boys,email,' . $deliveryBoy->id,
            'vehicle_type' => 'sometimes|in:bike,cycle,car',
            'license_number' => 'sometimes|max:50',
        ]);

        // Only update fields that are actually sent
        $data = array_filter(
            $request->only([
                'name',
                'mobile',
                'email',
                'vehicle_type',
                'license_number'
            ]),
            fn($value) => $value !== null && $value !== ''
        );

        if (empty($data)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'No data provided to update'
            ], 422);
        }

        $deliveryBoy->update($data);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Profile updated successfully',
            'data' => [
                'id' => $deliveryBoy->id,
                'name' => $deliveryBoy->name,
                'mobile' => $deliveryBoy->mobile,
                'email' => $deliveryBoy->email,
                'vehicle_type' => $deliveryBoy->vehicle_type,
                'license_number' => $deliveryBoy->license_number,
                'status' => $deliveryBoy->status,
            ]
        ], 200);
    }



    public function dashboardStats(Request $request)
    {
        $deliveryBoy = $request->user();

        if (!$deliveryBoy) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Unauthorized'
            ], 401);
        }

        $today = Carbon::today();

        //Total Deliveries (Delivered Orders)
        $totalDeliveries = Order::where('delivery_boy_id', $deliveryBoy->id)
            ->where('order_status', 'delivered')
            ->count();

        //  Today's Deliveries
        $todayDeliveries = Order::where('delivery_boy_id', $deliveryBoy->id)
            ->where('order_status', 'delivered')
            ->whereDate('delivered_at', $today) // agar nahi hai to updated_at use karo
            ->count();

        // Pending Orders
        $pendingOrders = Order::where('delivery_boy_id', $deliveryBoy->id)
            ->whereIn('order_status', [
                'pending',
                'confirmed',
                'pickup',
                'out_for_delivery'
            ])
            ->count();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Dashboard stats fetched successfully',
            'data' => [
                'total_deliveries' => $totalDeliveries,
                'today_deliveries' => $todayDeliveries,
                'pending_orders' => $pendingOrders,
            ]
        ], 200);


    }


    public function pendingDeliveries()
    {
        $orders = Order::with(['user', 'deliveryBoy'])
            ->whereNotIn('order_status', ['delivered', 'cancelled'])
            ->get()
            ->map(function ($order) {

                return [
                    'order_number' => $order->order_number,

                    'name' => $order->name
                        ?? optional($order->user)->name
                        ?? 'N/A',

                    'address' => $order->address,

                    'assigned_to' => $order->deliveryBoy
                        ? $order->deliveryBoy->name
                        : 'Not Assigned',

                    'status' => $order->deliveryBoy
                        ? $order->order_status
                        : 'Pending',
                ];
            });

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $orders
        ]);
    }

}
