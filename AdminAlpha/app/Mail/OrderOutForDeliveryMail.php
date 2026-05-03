<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderOutForDeliveryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $deliveryBoy;

    public function __construct($order, $deliveryBoy)
    {
        $this->order = $order;
        $this->deliveryBoy = $deliveryBoy;
    }

    public function build()
    {
        return $this->subject('Your order is out for delivery 🚚')
            ->view('emails.order_out_for_delivery');
    }
}
