<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rider_id')->constrained('users');
            $table->foreignId('driver_id')->nullable()->constrained('users');
            $table->string('ride_type');
            $table->string('status');
            $table->foreignId('pickup_place_id')->constrained('places');
            $table->foreignId('dropoff_place_id')->constrained('places');
            $table->decimal('distance_miles', 6, 2);
            $table->unsignedInteger('fare_cents');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
