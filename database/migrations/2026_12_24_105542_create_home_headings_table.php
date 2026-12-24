<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('home_headings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 30)->unique();
            $table->string('label')->nullable();
            $table->string('title')->nullable();
            $table->string('highlight')->nullable();
            $table->string('text', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_headings');
    }
};