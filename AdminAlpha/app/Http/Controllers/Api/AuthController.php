<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    // register
  public function register(Request $request)
{
    $request->validate([
        'first_name' => 'required|string',
        'last_name'  => 'required|string',
        'email'      => 'required|email|unique:users',
        'phone'      => 'required|unique:users',
        'password'   => 'required|min:6|confirmed'
      
    ]);

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'password'   => Hash::make($request->password),
    ]);

    return response()->json([
        'status'  => true,
        'flag'    => 1,
        'message' => 'User registered successfully',
        'data'    => $user
    ], 201);
}


    // LOGIN 
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
           
            return response()->json([
                'status'  => false,
                'flag'    => 0,
                'message' => 'Invalid email or password'
            ], 401);
        }

      
        $user->tokens()->delete();

       
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'flag'    => 1,
            'message' => 'Login successful',
            'token'   => $token,
            'data'    => $user
        ]);
    }

    // LOGOUT 
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => true,
            'flag'    => 1,
            'message' => 'Logged out successfully'
        ]);
    }


    
public function changePassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'password'     => 'required|min:6|confirmed',
    ]);

    $user = $request->user(); // logged-in user

   
    if (!Hash::check($request->old_password, $user->password)) {
        throw ValidationException::withMessages([
            'old_password' => ['Old password is incorrect.'],
        ]);

         return response()->json([
        'status'  => false,
        'flag'    => 0, 
        'message' => 'Old password is incorrect. Please Enter Valid Old Password.'
    ]);

    }

    //Update password
    $user->password = Hash::make($request->password);
    $user->save();

//all token delete
    $user->tokens()->delete();

    return response()->json([
        'status'  => true,
        'flag'    => 1,
        'message' => 'Password changed successfully. Please login again.'
    ]);
}

}
