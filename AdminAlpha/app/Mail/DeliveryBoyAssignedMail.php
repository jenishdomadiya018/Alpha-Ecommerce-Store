<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliveryBoyAssignedMail extends Mailable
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
        return $this->subject('Your order has been picked up 🚚')
            ->view('emails.delivery_boy_assigned');
    }
}
