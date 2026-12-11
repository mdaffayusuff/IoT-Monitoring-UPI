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
        Schema::table('location_histories', function (Blueprint $table) {
            $table->renameColumn('volume_plastik', 'weight_plastik');
            $table->renameColumn('volume_logam', 'weight_logam');
            $table->renameColumn('volume_kertas', 'weight_kertas');
            $table->renameColumn('volume_botolPlastik', 'weight_botolPlastik');
            $table->renameColumn('volume_kaca', 'weight_kaca');
            $table->renameColumn('volume_residu', 'weight_residu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('location_histories', function (Blueprint $table) {
            $table->renameColumn('weight_plastik', 'volume_plastik');
            $table->renameColumn('weight_logam', 'volume_logam');
            $table->renameColumn('weight_kertas', 'volume_kertas');
            $table->renameColumn('weight_botolPlastik', 'volume_botolPlastik');
            $table->renameColumn('weight_kaca', 'volume_kaca');
            $table->renameColumn('weight_residu', 'volume_residu');
        });
    }
};
