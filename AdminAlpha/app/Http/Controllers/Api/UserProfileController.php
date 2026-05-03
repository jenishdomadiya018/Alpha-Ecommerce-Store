<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user(); // logged-in user

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => [
                'nullable',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Profile updated successfully',
            'data' => $user
        ]);
    }

    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'member_since' => $user->created_at->format('F Y'),
            ]
        ]);
    }

}
