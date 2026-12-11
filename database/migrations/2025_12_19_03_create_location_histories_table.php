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
        Schema::create('location_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->float('volume_plastik')->default(0);
            $table->float('volume_logam')->default(0);
            $table->float('volume_kertas')->default(0);
            $table->float('volume_botolPlastik')->default(0);
            $table->float('volume_kaca')->default(0);
            $table->float('volume_residu')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_histories');
    }
};
