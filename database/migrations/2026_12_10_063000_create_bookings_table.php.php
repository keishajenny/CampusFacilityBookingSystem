<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Student who makes the booking
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Facility being booked
            $table->foreignId('facility_id')
                ->constrained('facilities')
                ->restrictOnDelete();

            // Booking schedule
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            // Reason for booking
            $table->text('purpose');

            // Booking approval status
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
