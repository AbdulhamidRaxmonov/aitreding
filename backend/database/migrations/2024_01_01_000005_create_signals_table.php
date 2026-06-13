<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Admin who created
            $table->string('symbol'); // BTC/USDT, EUR/USD, AAPL
            $table->enum('market_type', ['crypto', 'forex', 'stocks', 'commodities', 'indices']);
            $table->enum('signal_type', ['buy', 'sell']);
            $table->decimal('entry_price', 18, 8)->nullable();
            $table->decimal('stop_loss', 18, 8)->nullable();
            $table->decimal('take_profit_1', 18, 8)->nullable();
            $table->decimal('take_profit_2', 18, 8)->nullable();
            $table->decimal('take_profit_3', 18, 8)->nullable();
            $table->string('timeframe')->nullable(); // 1h, 4h, 1d
            $table->string('risk_level')->nullable(); // low, medium, high
            $table->decimal('risk_reward_ratio', 8, 2)->nullable();
            $table->text('analysis')->nullable();
            $table->string('chart_image')->nullable();
            $table->enum('status', ['active', 'hit_tp1', 'hit_tp2', 'hit_tp3', 'hit_sl', 'cancelled', 'expired'])->default('active');
            $table->decimal('result_pips', 10, 4)->nullable();
            $table->decimal('result_percentage', 8, 2)->nullable();
            $table->boolean('is_premium')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['market_type', 'status']);
            $table->index(['symbol', 'signal_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signals');
    }
};
