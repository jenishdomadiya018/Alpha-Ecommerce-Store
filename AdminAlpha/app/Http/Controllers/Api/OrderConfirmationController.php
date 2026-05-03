<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderConfirmationController extends Controller
{

    // GET ORDER CONFIRMATION
    public function orderConfirmation(Request $request)
    {
        // Logged-in user
        $user = $request->user();

        // Start & End delivery date
        $startDate = Carbon::now()->addDays(4);
        $endDate = Carbon::now()->addDays(6);

        // Format: October 30 - November 1, 2023
        $estimatedDelivery = $startDate->format('F d') . ' - ' . $endDate->format('F d, Y');

        return response()->json([
            'status' => true,
            'data' => [
                'email' => $user->email,
                'estimated_delivery' => $estimatedDelivery
            ]
        ], 200);
    }
}
