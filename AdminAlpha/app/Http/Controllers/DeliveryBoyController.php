<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeliveryBoy;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DeliveryBoyController extends Controller
{
    public function store(Request $request)
    {
        //Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|unique:delivery_boys,email',
            'vehicle_type' => 'required|in:bike,cycle,car',
            'license_number' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        //password auto generate
        $plainPassword = Str::random(6);

        //save delivery boy to database
        $deliveryBoy = DeliveryBoy::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'vehicle_type' => $request->vehicle_type,
            'license_number' => $request->license_number,
            'status' => $request->status,
            'password' => Hash::make($plainPassword), //hashed
            'is_available' => true,
        ]);

        //send emaul with details
        Mail::send('emails.deliveryboy_credentials', [
            'name' => $deliveryBoy->name,
            'email' => $deliveryBoy->email,
            'password' => $plainPassword,
        ], function ($message) use ($deliveryBoy) {
            $message->to($deliveryBoy->email)
                ->subject('Delivery Boy Login Credentials');
        });

        return redirect()->back()->with('success', 'Delivery boy added & credentials sent to email.');
    }


    public function dlogin()
    {
        return view('dlogin.deliverboylogin');
    }
}
