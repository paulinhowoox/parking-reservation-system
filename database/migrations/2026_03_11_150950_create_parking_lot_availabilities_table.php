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
        Schema::create('parking_lot_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_lot_id')->constrained();
            $table->timestamp('time_slot');
            $table->integer('available_spots');
            $table->timestamps();

            $table->unique(['parking_lot_id', 'time_slot']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_lot_availabilities');
    }
};
