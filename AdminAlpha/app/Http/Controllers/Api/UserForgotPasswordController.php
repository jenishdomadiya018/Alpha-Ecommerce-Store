<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\userforgototp;

class UserForgotPasswordController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // User email se fetch hoga
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Email does not match our records'
            ], 404);
        }

        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => $otp,
                'created_at' => now()
            ]
        );

        // OTP mail
        try {
            Mail::to($user->email)->send(
                new userforgototp($otp, $user->first_name) // ya $user->name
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


    // 2️VERIFY OTP (OTP PAGE)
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
            DB::table('password_resets')->delete();

            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'OTP expired'
            ], 400);
        }

        // OTP verified → mark time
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

    // RESET PASSWORD (NO OTP PAGE)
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

        // allow reset within 5 min after verify
        if (Carbon::parse($record->created_at)->diffInMinutes(now()) > 5) {
            DB::table('password_resets')->delete();

            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Reset session expired'
            ], 400);
        }

        User::where('email', $record->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_resets')->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Password reset successfully'
        ]);
    }
}
