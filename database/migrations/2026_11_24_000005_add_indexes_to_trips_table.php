<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // the trip history asks "this rider's trips, newest first" on every visit: an index answers that fast
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->index(['rider_id', 'created_at']);
            $table->index(['driver_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropIndex(['rider_id', 'created_at']);
            $table->dropIndex(['driver_id', 'created_at']);
            $table->dropIndex(['status']);
        });
    }
};
