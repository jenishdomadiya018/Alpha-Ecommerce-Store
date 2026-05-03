<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delivery_boys', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('mobile', 20);
            $table->string('email')->unique();
            $table->string('password');

            $table->enum('vehicle_type', ['bike', 'cycle', 'car']);
            $table->string('license_number')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');


            $table->timestamp('last_login_at')->nullable();
            $table->boolean('is_available')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_boys');
    }
};
