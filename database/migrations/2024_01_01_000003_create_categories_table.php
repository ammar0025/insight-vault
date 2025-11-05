<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_profile_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // income, expense
            $table->string('color')->default('#3B82F6');
            $table->text('auto_categorization_rules')->nullable(); // JSON rules for auto-categorization
            $table->decimal('budget_limit', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
