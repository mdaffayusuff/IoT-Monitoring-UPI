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
        Schema::table('waste_readings', function (Blueprint $table) {
            $table->renameColumn('volume_m3', 'volume_liters');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_readings', function (Blueprint $table) {
            $table->renameColumn('volume_liters', 'volume_m3');
        });
    }
};
