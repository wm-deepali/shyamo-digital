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
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->string('whatsapp_number', 15)->nullable()->after('email');
            $table->boolean('whatsapp_opt_in')->default(false)->after('whatsapp_number');
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'whatsapp_opt_in']);
        });
    }
};
