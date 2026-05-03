<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('phone_number');
            $table->text('address');

            $table->enum('order_status', [
                'pending','confirmed','shipped','delivered','cancelled'
            ])->default('confirmed');

            $table->enum('payment_method', ['cod','card'])->default('cod');
            $table->enum('payment_status', ['pending','paid','failed'])->default('pending');

            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_charge', 10, 2)->default(50);
            $table->decimal('total_amount', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
