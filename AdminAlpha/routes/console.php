<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Order;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::call(function () {
    Order::where('payment_method', 'card')
        ->where('order_status', 'payment_pending')
        ->where('created_at', '<=', now()->subMinutes(3))
        ->update([
            'order_status' => 'cancelled',
            'payment_status' => 'failed',
        ]);
})->everyMinute();
