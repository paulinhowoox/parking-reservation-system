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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('car_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('parking_lot_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamp('start_time');
            $table->timestamp('end_time');
            $table->timestamp('expires_at')->nullable();
            $table->decimal('total_price', 10, 2);

            $table->enum('status', [
                'pending',
                'reserved',
                'awaiting_payment',
                'cancelled'
            ])->default('pending');

            $table->timestamps();

            $table->index([
                'parking_lot_id',
                'start_time',
                'end_time',
                'status'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
