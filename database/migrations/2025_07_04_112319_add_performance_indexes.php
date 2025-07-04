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
        // CRITICAL INDEXES - Highest Performance Impact
        
        // 1. Users table - Critical for cleaner assignment queries
        Schema::table('users', function (Blueprint $table) {
            // Critical for round-robin cleaner assignment (ORDER BY last_assigned_at)
            $table->index(['role', 'last_assigned_at'], 'idx_users_role_last_assigned');
            
            // For admin notifications with Telegram
            $table->index(['role', 'telegram_phone'], 'idx_users_admin_telegram');
        });

        // 2. Cleaner Availabilities - Essential for availability checking
        Schema::table('cleaner_availabilities', function (Blueprint $table) {
            // Critical for day-based availability lookups
            $table->index(['day_of_week', 'is_available', 'user_id'], 'idx_cleaner_avail_lookup');
            
            // For time range queries in availability checking
            $table->index(['user_id', 'day_of_week', 'is_available', 'from_time', 'to_time'], 'idx_cleaner_avail_time');
        });

        // 3. Bookings table - Most critical for conflict detection and dashboards
        Schema::table('bookings', function (Blueprint $table) {
            // CRITICAL: For cleaner conflict checking in assignment logic
            $table->index(['cleaner_id', 'date', 'status'], 'idx_bookings_cleaner_date_status');
            
            // For time-based availability checking
            $table->index(['date', 'time', 'status'], 'idx_bookings_date_time_status');
            
            // For booking history (user dashboard)
            $table->index(['user_id', 'created_at'], 'idx_bookings_user_created');
            
            // For cleaner dashboard (upcoming bookings)
            $table->index(['cleaner_id', 'date', 'time'], 'idx_bookings_cleaner_upcoming');
            
            // For service-based filtering and analytics
            $table->index(['service_type', 'date'], 'idx_bookings_service_date');
            
            // For city-based filtering in admin
            $table->index(['city_id', 'date', 'status'], 'idx_bookings_city_date');
            
            // For status-based reporting
            $table->index(['status', 'created_at'], 'idx_bookings_status_created');
        });

        // 4. Booking Assignments - For assignment tracking
        Schema::table('booking_assignments', function (Blueprint $table) {
            // For cleaner assignment history
            $table->index(['cleaner_id', 'assigned_at'], 'idx_assignments_cleaner_assigned');
            
            // For pending assignment queries
            $table->index(['status', 'assigned_at'], 'idx_assignments_status_assigned');
        });

        // 5. Cities table - Additional city-based optimizations
        Schema::table('cities', function (Blueprint $table) {
            // For ordered city listings (booking form)
            $table->index(['is_active', 'sort_order'], 'idx_cities_active_sort');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes in reverse order
        
        Schema::table('cities', function (Blueprint $table) {
            $table->dropIndex('idx_cities_active_sort');
        });

        Schema::table('booking_assignments', function (Blueprint $table) {
            $table->dropIndex('idx_assignments_cleaner_assigned');
            $table->dropIndex('idx_assignments_status_assigned');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('idx_bookings_cleaner_date_status');
            $table->dropIndex('idx_bookings_date_time_status');
            $table->dropIndex('idx_bookings_user_created');
            $table->dropIndex('idx_bookings_cleaner_upcoming');
            $table->dropIndex('idx_bookings_service_date');
            $table->dropIndex('idx_bookings_city_date');
            $table->dropIndex('idx_bookings_status_created');
        });

        Schema::table('cleaner_availabilities', function (Blueprint $table) {
            $table->dropIndex('idx_cleaner_avail_lookup');
            $table->dropIndex('idx_cleaner_avail_time');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_last_assigned');
            $table->dropIndex('idx_users_admin_telegram');
        });
    }
};