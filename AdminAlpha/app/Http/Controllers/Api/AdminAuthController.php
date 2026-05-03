<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // ADMIN LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Create Sanctum Token
        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Admin login successful',
            'token' => $token,
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email
            ]
        ]);
    }

    // ADMIN LOGOUT
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Logged out from devices successfully'
        ]);
    }


    // CHANGE EMAIL
    public function changeEmail(Request $request)
    {
        $admin = $request->user(); // Sanctum se authenticated admin

        $request->validate([
            'new_email' => 'required|email|unique:admins,email',
            'current_password' => 'required'
        ]);

        // Check current password
        if (!Hash::check($request->current_password, $admin->password)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Current password is incorrect'
            ], 401);
        }

        // Update email
        $admin->email = $request->new_email;
        $admin->save();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Email changed successfully',
            'admin' => [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email
            ]
        ]);
    }


    // CHANGE PASSWORD
    public function changePassword(Request $request)
    {
        $admin = $request->user(); // Authenticated admin

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        // Check old password
        if (!Hash::check($request->old_password, $admin->password)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Old password is incorrect'
            ], 401);
        }

        // Update password
        $admin->password = Hash::make($request->new_password);
        $admin->save();


        //Logout from all devices
        $admin->tokens()->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Password changed successfully. Please login again.'
        ]);
    }



}
