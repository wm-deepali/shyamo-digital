<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('service_centres', function (Blueprint $table) {
            $table->id();
            // plain indexed columns: avoids foreign key type mismatch with old states/cities tables
            $table->unsignedBigInteger('state_id')->index();
            $table->unsignedBigInteger('city_id')->index();
            $table->string('title');
            $table->text('address');
            $table->string('pincode', 6)->index();
            $table->text('map_url')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_centres');
    }
};
