<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Free, Weekly, Monthly, Annual
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 10)->default('USD');
            $table->enum('interval', ['day', 'week', 'month', 'year'])->default('month');
            $table->integer('interval_count')->default(1);
            $table->integer('daily_analyses_limit')->default(3); // -1 = unlimited
            $table->boolean('has_advanced_analysis')->default(false);
            $table->boolean('has_signals')->default(false);
            $table->boolean('has_trading_journal')->default(false);
            $table->boolean('has_priority_support')->default(false);
            $table->boolean('has_ad_free')->default(false);
            $table->json('features')->nullable(); // Additional feature list
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
