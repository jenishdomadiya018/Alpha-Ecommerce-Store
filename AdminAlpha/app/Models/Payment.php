<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'transaction_id',
        'amount',
        'payment_method',
        'payment_status',
    ];

    
     //Payment belongs to Order
     
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Payment belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
