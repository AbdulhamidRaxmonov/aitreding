<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('image_path'); // Stored chart image
            $table->string('original_filename')->nullable();
            $table->enum('market_type', ['crypto', 'forex', 'stocks', 'commodities', 'indices'])->default('crypto');
            $table->string('symbol')->nullable(); // BTC/USDT, EUR/USD, etc.
            $table->string('timeframe')->nullable(); // 1m, 5m, 15m, 1h, 4h, 1d
            $table->enum('trade_type', ['spot', 'futures', 'both'])->default('spot');

            // AI Analysis Results
            $table->enum('signal', ['strong_buy', 'buy', 'neutral', 'sell', 'strong_sell'])->nullable();
            $table->decimal('confidence_score', 5, 2)->nullable(); // 0-100
            $table->text('summary')->nullable();
            $table->text('trend_analysis')->nullable();
            $table->text('support_resistance')->nullable();
            $table->text('patterns_detected')->nullable();
            $table->text('indicators_analysis')->nullable();
            $table->text('entry_points')->nullable();
            $table->text('exit_points')->nullable();
            $table->text('stop_loss')->nullable();
            $table->text('take_profit')->nullable();
            $table->text('risk_reward_ratio')->nullable();
            $table->text('recommendation')->nullable();
            $table->json('full_analysis')->nullable(); // Full AI response JSON

            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->integer('tokens_used')->default(0);
            $table->boolean('is_premium_analysis')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'created_at']);
            $table->index(['market_type', 'signal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_analyses');
    }
};
