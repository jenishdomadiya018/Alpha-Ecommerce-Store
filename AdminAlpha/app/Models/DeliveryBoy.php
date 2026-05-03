<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class DeliveryBoy extends Authenticatable
{
    use HasFactory,HasApiTokens;
    

    protected $table = 'delivery_boys';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'vehicle_type',
        'license_number',
        'status',
        'last_login_at',
        'is_available',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
        'is_available'  => 'boolean',
    ];

    public function orders()
{
    return $this->hasMany(Order::class, 'delivery_boy_id');
}

}
