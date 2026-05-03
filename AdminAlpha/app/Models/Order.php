<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'name',
        'phone_number',
        'address',
        'order_status',
        'payment_method',
        'payment_status',
        'subtotal',
        'shipping_charge',
        'total_amount'
    ];

    // ADD THIS RELATION
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function deliveryBoy()
{
    return $this->belongsTo(DeliveryBoy::class, 'delivery_boy_id');
}


}
