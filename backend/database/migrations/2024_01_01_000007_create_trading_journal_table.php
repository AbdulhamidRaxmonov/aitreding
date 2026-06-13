<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trading_journal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('symbol');
            $table->enum('market_type', ['crypto', 'forex', 'stocks', 'commodities']);
            $table->enum('trade_type', ['buy', 'sell']);
            $table->decimal('entry_price', 18, 8);
            $table->decimal('exit_price', 18, 8)->nullable();
            $table->decimal('quantity', 18, 8)->nullable();
            $table->decimal('stop_loss', 18, 8)->nullable();
            $table->decimal('take_profit', 18, 8)->nullable();
            $table->decimal('profit_loss', 18, 8)->nullable();
            $table->decimal('profit_loss_percentage', 8, 2)->nullable();
            $table->string('timeframe')->nullable();
            $table->text('notes')->nullable();
            $table->string('screenshot')->nullable();
            $table->enum('emotion', ['confident', 'fearful', 'greedy', 'neutral', 'excited', 'anxious'])->nullable();
            $table->enum('outcome', ['win', 'loss', 'breakeven', 'open'])->default('open');
            $table->enum('strategy', ['trend_following', 'breakout', 'scalping', 'swing', 'reversal', 'other'])->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'outcome']);
            $table->index(['user_id', 'market_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trading_journal');
    }
};
