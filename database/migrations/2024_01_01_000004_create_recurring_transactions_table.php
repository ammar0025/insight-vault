<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->string('type'); // income, expense
            $table->decimal('amount', 15, 2);
            $table->string('description');
            $table->string('frequency'); // daily, weekly, monthly, yearly
            $table->integer('interval')->default(1); // Every X days/weeks/months
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('day_of_month')->nullable(); // For monthly: which day
            $table->boolean('is_active')->default(true);
            $table->date('last_processed_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_transactions');
    }
};
