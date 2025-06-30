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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Location & Time (Step 1)
            $table->string('address');
            $table->date('date');
            $table->time('time');
            $table->integer('hours');
            
            // Service Type (Step 2)
            $table->string('service_type'); // 'basic', 'deep', 'moveinout'
            $table->decimal('price_per_hour', 8, 2);
            $table->decimal('total_price', 8, 2);
            
            // Customer Details (Step 3)
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->text('instructions')->nullable();
            
            // Status and timestamps
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->boolean('terms_accepted')->default(false);
            $table->timestamps();
            
            // Indexes for common queries
            $table->index(['user_id', 'date']);
            $table->index(['status', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};