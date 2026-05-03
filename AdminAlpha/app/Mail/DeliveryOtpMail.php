<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DeliveryOtpMail extends Mailable
{
    public $order;
    public $otp;

    public function __construct($order, $otp)
    {
        $this->order = $order;
        $this->otp   = $otp;
    }

    public function build()
    {
        return $this
            ->subject('Your Delivery OTP')
            ->view('emails.delivery_otp');
    }
}
