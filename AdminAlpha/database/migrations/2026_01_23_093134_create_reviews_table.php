<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();


            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');


            $table->foreignId('product_id')
                ->constrained()
                ->onDelete('cascade');


            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->tinyInteger('overall_rating');
            $table->string('review_title');
            $table->text('review_text');
            $table->string('reviewer_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
