<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SignalsSeeder extends Seeder
{
    public function run(): void
    {
        $signals = [
            [
                'symbol' => 'BTC/USDT',
                'market_type' => 'crypto',
                'signal_type' => 'buy',
                'entry_price' => 67500.00,
                'stop_loss' => 65000.00,
                'take_profit_1' => 70000.00,
                'take_profit_2' => 72500.00,
                'take_profit_3' => 75000.00,
                'timeframe' => '4h',
                'risk_level' => 'medium',
                'risk_reward_ratio' => 2.50,
                'analysis' => 'Bitcoin is forming a bullish flag pattern on the 4H chart. Strong support at $65,000. RSI showing oversold conditions. MACD bullish crossover confirmed.',
                'status' => 'active',
                'is_premium' => false,
                'expires_at' => now()->addDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'symbol' => 'EUR/USD',
                'market_type' => 'forex',
                'signal_type' => 'sell',
                'entry_price' => 1.08500,
                'stop_loss' => 1.09200,
                'take_profit_1' => 1.07800,
                'take_profit_2' => 1.07200,
                'take_profit_3' => 1.06500,
                'timeframe' => '1h',
                'risk_level' => 'low',
                'risk_reward_ratio' => 3.00,
                'analysis' => 'EUR/USD showing bearish divergence on RSI. Key resistance at 1.0880 holding. Dollar strengthening on Fed hawkish signals.',
                'status' => 'active',
                'is_premium' => true,
                'expires_at' => now()->addDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'symbol' => 'ETH/USDT',
                'market_type' => 'crypto',
                'signal_type' => 'buy',
                'entry_price' => 3200.00,
                'stop_loss' => 3050.00,
                'take_profit_1' => 3400.00,
                'take_profit_2' => 3600.00,
                'take_profit_3' => 3800.00,
                'timeframe' => '1d',
                'risk_level' => 'medium',
                'risk_reward_ratio' => 2.00,
                'analysis' => 'Ethereum breaking out of consolidation zone. Volume surge confirming breakout. EMA 50 acting as dynamic support.',
                'status' => 'active',
                'is_premium' => false,
                'expires_at' => now()->addDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'symbol' => 'XAU/USD',
                'market_type' => 'commodities',
                'signal_type' => 'buy',
                'entry_price' => 2300.00,
                'stop_loss' => 2270.00,
                'take_profit_1' => 2340.00,
                'take_profit_2' => 2380.00,
                'take_profit_3' => 2420.00,
                'timeframe' => '4h',
                'risk_level' => 'low',
                'risk_reward_ratio' => 4.00,
                'analysis' => 'Gold forming inverse head and shoulders pattern. Geopolitical tensions supporting safe-haven demand. Strong weekly support holding.',
                'status' => 'active',
                'is_premium' => true,
                'expires_at' => now()->addDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('signals')->insert($signals);
    }
}
