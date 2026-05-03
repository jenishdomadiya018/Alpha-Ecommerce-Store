<h3>Order Delivered OTP</h3>

<p>Dear {{ $order->user->first_name }},</p>

<p>Your OTP for order <b>#{{ $order->id }}</b> is:</p>

<h2>{{ $otp }}</h2>

<p>This OTP is valid for 2 minutes.</p>

<p>Thank you!</p>
