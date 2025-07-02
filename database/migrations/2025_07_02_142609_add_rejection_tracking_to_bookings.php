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
        Schema::table('bookings', function (Blueprint $table) {
            $table->json('rejected_cleaner_ids')->nullable()->after('cleaner_id');
            $table->integer('assignment_attempts')->default(0)->after('rejected_cleaner_ids');
            $table->integer('max_assignment_attempts')->default(3)->after('assignment_attempts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['rejected_cleaner_ids', 'assignment_attempts', 'max_assignment_attempts']);
        });
    }
};