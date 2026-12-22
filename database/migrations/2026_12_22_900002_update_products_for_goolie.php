<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('price_type', 10)->default('single'); // single | slab
            $table->unsignedInteger('weight')->nullable();       // grams
            $table->decimal('length', 8, 2)->nullable();         // cm
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
        });

        Schema::create('product_price_slabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('variant_id')->nullable()->index(); // null = whole product
            $table->unsignedInteger('min_qty');
            $table->unsignedInteger('max_qty')->nullable();                // null = and above
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        Schema::create('device_brand_product', function (Blueprint $table) {
            $table->foreignId('device_brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['device_brand_id', 'product_id']);
        });

        Schema::create('device_model_product', function (Blueprint $table) {
            $table->foreignId('device_model_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['device_model_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_model_product');
        Schema::dropIfExists('device_brand_product');
        Schema::dropIfExists('product_price_slabs');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price_type', 'weight', 'length', 'width', 'height']);
        });
    }
};
