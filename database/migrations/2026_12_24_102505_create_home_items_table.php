<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('home_items', function (Blueprint $table) {
            $table->id();
            $table->string('section', 30)->index();
            $table->string('label')->nullable();
            $table->string('title');
            $table->string('description', 500)->nullable();
            $table->string('image')->nullable();
            $table->string('logo')->nullable();
            $table->string('video')->nullable();
            $table->string('button_text', 60)->nullable();
            $table->string('button_url')->nullable();
            $table->string('coupon_code', 50)->nullable();
            $table->string('badge', 50)->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
    }
};