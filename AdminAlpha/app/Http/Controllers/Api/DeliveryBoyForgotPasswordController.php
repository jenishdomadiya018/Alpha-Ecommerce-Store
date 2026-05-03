<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryBoy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\deliveryboyforgototp;

class DeliveryBoyForgotPasswordController extends Controller
{
    // SEND OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Delivery Boy email se fetch hoga
        $deliveryBoy = DeliveryBoy::where('email', $request->email)->first();

        if (!$deliveryBoy) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Email does not match our records'
            ], 404);
        }

        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $deliveryBoy->email],
            [
                'token' => $otp,
                'created_at' => now()
            ]
        );

        //OTP Mail
        try {
            Mail::to($deliveryBoy->email)->send(
                new deliveryboyforgototp($otp, $deliveryBoy->name)
            );
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Failed to send OTP email. Please check server SMTP configuration.'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'OTP sent to registered email'
        ]);
    }

    // VERIFY OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        $record = DB::table('password_resets')
            ->where('token', $request->otp)
            ->first();

        if (!$record) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Invalid OTP'
            ], 400);
        }

        // OTP expire in 60 min (Extended for testing)
        if (Carbon::parse($record->created_at)->diffInMinutes(now()) > 60) {
            DB::table('password_resets')->where('email', $record->email)->delete();

            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'OTP expired'
            ], 400);
        }

        //Mark verified time
        DB::table('password_resets')
            ->where('email', $record->email)
            ->update([
                'created_at' => now()
            ]);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'OTP verified successfully'
        ]);
    }

    // RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $record = DB::table('password_resets')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$record) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'OTP not verified'
            ], 400);
        }

        // Allow reset within 5 min
        if (Carbon::parse($record->created_at)->diffInMinutes(now()) > 5) {
            DB::table('password_resets')->where('email', $record->email)->delete();

            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Reset session expired'
            ], 400);
        }

        DeliveryBoy::where('email', $record->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_resets')->where('email', $record->email)->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Password reset successfully'
        ]);
    }
}
