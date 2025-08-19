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
        Schema::table('users', function (Blueprint $table) {
            // Add nullable city_id foreign key - only cleaners will have this populated
            $table->foreignId('city_id')->nullable()->constrained('cities')->onDelete('set null');
            
            // Add index for efficient cleaner queries
            $table->index(['role', 'city_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop index and foreign key
            $table->dropIndex(['role', 'city_id']);
            $table->dropForeign(['city_id']);
            $table->dropColumn('city_id');
        });
    }
};
