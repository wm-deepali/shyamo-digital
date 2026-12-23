<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipping_settings', function (Blueprint $table) {
            $table->id();

            // default when a category has no shipping type
            $table->enum('shipping_type', ['weight', 'dimension', 'pcs'])->default('weight');
            $table->decimal('free_delivery_threshold', 10, 2)->nullable();

            // By weight (grams)
            $table->unsignedInteger('min_weight')->nullable();
            $table->unsignedInteger('weight_step')->default(500);
            $table->decimal('weight_local_charge', 10, 2)->default(0);
            $table->decimal('weight_local_extra', 10, 2)->default(0);
            $table->decimal('weight_state_charge', 10, 2)->default(0);
            $table->decimal('weight_state_extra', 10, 2)->default(0);
            $table->decimal('weight_inter_charge', 10, 2)->default(0);
            $table->decimal('weight_inter_extra', 10, 2)->default(0);

            // By dimension (volumetric weight in grams)
            $table->unsignedInteger('dim_divisor')->default(5000);
            $table->unsignedInteger('min_dim_weight')->nullable();
            $table->unsignedInteger('dim_step')->default(500);
            $table->decimal('dim_local_charge', 10, 2)->default(0);
            $table->decimal('dim_local_extra', 10, 2)->default(0);
            $table->decimal('dim_state_charge', 10, 2)->default(0);
            $table->decimal('dim_state_extra', 10, 2)->default(0);
            $table->decimal('dim_inter_charge', 10, 2)->default(0);
            $table->decimal('dim_inter_extra', 10, 2)->default(0);

            // By number of pcs
            $table->unsignedInteger('min_pcs')->nullable();
            $table->decimal('pcs_local_charge', 10, 2)->default(0);
            $table->decimal('pcs_local_extra', 10, 2)->default(0);
            $table->decimal('pcs_state_charge', 10, 2)->default(0);
            $table->decimal('pcs_state_extra', 10, 2)->default(0);
            $table->decimal('pcs_inter_charge', 10, 2)->default(0);
            $table->decimal('pcs_inter_extra', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_settings');
    }
};