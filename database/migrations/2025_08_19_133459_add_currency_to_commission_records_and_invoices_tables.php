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
        // Add currency to commission_records table
        Schema::table('commission_records', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD')->after('commission_rate');
        });
        
        // Add currency to monthly_invoices table
        Schema::table('monthly_invoices', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD')->after('total_jobs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commission_records', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
        
        Schema::table('monthly_invoices', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
    }
};
