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
        Schema::create('iot_monitors', function (Blueprint $table) {
            $table->string('device_id')->primary();
            $table->string('device_name')->nullable();
            $table->foreignId('location_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('trashbin_type')->nullable()->constrained('bin_types', 'id')->onUpdate('cascade')->onDelete('restrict');
            $table->float('raw_plastik')->nullable();
            $table->float('raw_logam')->nullable();
            $table->float('raw_kertas')->nullable();
            $table->float('raw_botolPlastik')->nullable();
            $table->float('raw_kaca')->nullable();
            $table->float('raw_residu')->nullable();
            $table->float('fill_level_plastik')->nullable();
            $table->float('fill_level_logam')->nullable();
            $table->float('fill_level_kertas')->nullable();
            $table->float('fill_level_botolPlastik')->nullable();
            $table->float('fill_level_kaca')->nullable();
            $table->float('fill_level_residu')->nullable();
            $table->string('status')->default('normal');
            $table->dateTime('time_reported')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iot_monitors');
    }
};
