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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->cascadeOnDelete();
            $table->foreignId('car_id')
                  ->constrained('cars')
                  ->cascadeOnDelete();
            $table->foreignId('driver_id')
                  ->constrained('drivers')
                  ->cascadeOnDelete();
            $table->string('work_place')->nullable();
            $table->string('invoice_number')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->decimal('daily_rate', 8, 2);
            $table->decimal('days_count', 8, 2);
            $table->decimal('total_cost', 10, 2);
            $table->enum('status', ['booked', 'ongoing', 'completed', 'cancelled', 'financially_closed'])
                  ->default('booked');
                  
            $table->decimal('rebiana_pct_amount', 10, 2);
            $table->decimal('operate_pct_amount', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
