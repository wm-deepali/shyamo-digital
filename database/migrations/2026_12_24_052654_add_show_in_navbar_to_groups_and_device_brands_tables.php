<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['groups', 'device_brands'] as $name) {
            if (!Schema::hasColumn($name, 'show_in_navbar')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->boolean('show_in_navbar')->default(0)->after('status');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['groups', 'device_brands'] as $name) {
            if (Schema::hasColumn($name, 'show_in_navbar')) {
                Schema::table($name, function (Blueprint $table) {
                    $table->dropColumn('show_in_navbar');
                });
            }
        }
    }
};