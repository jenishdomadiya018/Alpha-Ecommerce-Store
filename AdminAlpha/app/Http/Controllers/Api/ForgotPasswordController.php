<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\adminforgototp;

class ForgotPasswordController extends Controller
{
    // send otp without any input
    public function sendOtp()
    {
        $admin = Admin::first();

        if (!$admin) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Admin not found'
            ], 404);
        }

        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $admin->email],
            [
                'token' => $otp,
                'created_at' => now()
            ]
        );

        Mail::to($admin->email)->send(new adminforgototp($otp));

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'OTP sent to admin email'
        ]);
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp' => 'required',
            'password' => 'required|min:6|confirmed'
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

        // expire otp in 2 min
        if (Carbon::parse($record->created_at)->diffInMinutes(now()) > 2) {
            DB::table('password_resets')->delete();

            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'OTP expired'
            ], 400);
        }

        // update password
        Admin::where('email', $record->email)->update([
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
