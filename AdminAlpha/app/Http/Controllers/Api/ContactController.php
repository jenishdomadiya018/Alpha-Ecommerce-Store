<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string',
        ]);

        //Admin ko email
        Mail::raw(
            "Name: {$request->name}\nEmail: {$request->email}\n\nMessage:\n{$request->message}",
            function ($mail) use ($request) {
                $mail->to('smilerise018@gmail.com')
                    ->subject('Contact Us: ' . $request->subject)
                    ->replyTo($request->email);
            }
        );

        //User ko Thank You email
        Mail::raw(
            "Hi {$request->name},\n\nThank you for contacting us.\nWe have received your message and will get back to you soon.\n\nRegards,\nYour Website Team",
            function ($mail) use ($request) {
                $mail->to($request->email)
                    ->subject('Thank you for contacting us');
            }
        );

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Message sent successfully'
        ]);
    }
}
