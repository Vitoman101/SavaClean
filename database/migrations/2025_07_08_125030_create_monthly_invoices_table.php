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
        Schema::create('monthly_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cleaner_id')->constrained('users')->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->integer('month');
            $table->integer('year');
            $table->decimal('total_earnings', 10, 2);
            $table->decimal('total_commission', 10, 2);
            $table->integer('total_jobs');
            $table->enum('status', ['draft', 'generated', 'sent', 'viewed']);
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();

            $table->unique(['cleaner_id', 'month', 'year']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_invoices');
    }
};
