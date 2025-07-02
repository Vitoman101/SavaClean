<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First update any existing statuses to valid values
        DB::statement("UPDATE bookings SET status = 'pending' WHERE status NOT IN ('pending', 'confirmed', 'in_progress', 'completed', 'cancelled')");
        
        // Now alter the enum to include new statuses
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'pending_assignment', 'assigned', 'confirmed', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert any new statuses to the old ones
        DB::statement("UPDATE bookings SET status = 'pending' WHERE status IN ('pending_assignment', 'assigned')");
        
        // Restore the original enum
        DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending'");
    }
};
