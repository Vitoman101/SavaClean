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
        Schema::table('cities', function (Blueprint $table) {
            // Add pricing columns for each service type
            $table->decimal('basic_cleaning_price_per_hour', 8, 2)->default(30.00)->after('is_active');
            $table->decimal('deep_cleaning_price_per_hour', 8, 2)->default(45.00)->after('basic_cleaning_price_per_hour');
            $table->decimal('moveinout_cleaning_price_per_hour', 8, 2)->default(50.00)->after('deep_cleaning_price_per_hour');
            
            // Add currency column for future international expansion
            $table->string('currency', 3)->default('USD')->after('moveinout_cleaning_price_per_hour');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn([
                'basic_cleaning_price_per_hour',
                'deep_cleaning_price_per_hour', 
                'moveinout_cleaning_price_per_hour',
                'currency'
            ]);
        });
    }
};