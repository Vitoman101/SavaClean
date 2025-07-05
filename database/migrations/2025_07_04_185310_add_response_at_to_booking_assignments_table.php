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
        Schema::table('booking_assignments', function (Blueprint $table) {
            $table->timestamp('response_at')->nullable()->after('responded_at');
            $table->text('notes')->nullable()->after('rejection_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_assignments', function (Blueprint $table) {
            $table->dropColumn(['response_at', 'notes']);
        });
    }
};
