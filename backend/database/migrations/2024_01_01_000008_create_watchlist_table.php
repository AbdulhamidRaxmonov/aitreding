<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watchlist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('symbol');
            $table->enum('market_type', ['crypto', 'forex', 'stocks', 'commodities', 'indices']);
            $table->string('name')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'symbol', 'market_type']);
        });

        Schema::create('market_data_cache', function (Blueprint $table) {
            $table->id();
            $table->string('symbol')->unique();
            $table->enum('market_type', ['crypto', 'forex', 'stocks', 'commodities', 'indices']);
            $table->decimal('price', 18, 8)->nullable();
            $table->decimal('change_24h', 8, 2)->nullable();
            $table->decimal('change_percentage_24h', 8, 4)->nullable();
            $table->decimal('volume_24h', 20, 2)->nullable();
            $table->decimal('market_cap', 20, 2)->nullable();
            $table->decimal('high_24h', 18, 8)->nullable();
            $table->decimal('low_24h', 18, 8)->nullable();
            $table->json('extra_data')->nullable();
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_data_cache');
        Schema::dropIfExists('watchlist');
    }
};
