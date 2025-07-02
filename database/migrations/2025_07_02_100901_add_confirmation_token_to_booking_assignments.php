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
            $table->string('confirmation_token', 64)->unique()->nullable()->after('status');
            $table->timestamp('token_expires_at')->nullable()->after('confirmation_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_assignments', function (Blueprint $table) {
            $table->dropColumn(['confirmation_token', 'token_expires_at']);
        });
    }
};
