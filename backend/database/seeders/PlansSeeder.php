<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('plans')->truncate();

        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Get started with basic chart analysis',
                'price' => 0,
                'currency' => 'USD',
                'interval' => 'month',
                'interval_count' => 1,
                'daily_analyses_limit' => 3,
                'has_advanced_analysis' => false,
                'has_signals' => false,
                'has_trading_journal' => true,
                'has_priority_support' => false,
                'has_ad_free' => false,
                'features' => json_encode([
                    '3 chart analyses per day',
                    'Basic AI analysis',
                    'Trading journal (5 entries)',
                    'Market overview',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Weekly',
                'slug' => 'weekly',
                'description' => 'Perfect for active traders',
                'price' => 3.99,
                'currency' => 'USD',
                'interval' => 'week',
                'interval_count' => 1,
                'daily_analyses_limit' => -1,
                'has_advanced_analysis' => true,
                'has_signals' => true,
                'has_trading_journal' => true,
                'has_priority_support' => false,
                'has_ad_free' => true,
                'features' => json_encode([
                    'Unlimited chart analyses',
                    'Advanced AI analysis',
                    'Entry/Exit points & Stop Loss',
                    'Trading signals (Crypto, Forex, Stocks)',
                    'Unlimited trading journal',
                    'Ad-free experience',
                    'Candlestick pattern detection',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Monthly',
                'slug' => 'monthly',
                'description' => 'Most popular for serious traders',
                'price' => 14.99,
                'currency' => 'USD',
                'interval' => 'month',
                'interval_count' => 1,
                'daily_analyses_limit' => -1,
                'has_advanced_analysis' => true,
                'has_signals' => true,
                'has_trading_journal' => true,
                'has_priority_support' => true,
                'has_ad_free' => true,
                'features' => json_encode([
                    'Unlimited chart analyses',
                    'Advanced AI analysis with confidence score',
                    'Entry/Exit points, Stop Loss & Take Profit',
                    'Premium trading signals',
                    'Unlimited trading journal',
                    'Ad-free experience',
                    'Priority support',
                    'Risk/Reward ratio analysis',
                    'Multi-timeframe analysis',
                    'Watchlist with alerts',
                ]),
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Annual',
                'slug' => 'annual',
                'description' => 'Best value - Save 60%',
                'price' => 49.99,
                'currency' => 'USD',
                'interval' => 'year',
                'interval_count' => 1,
                'daily_analyses_limit' => -1,
                'has_advanced_analysis' => true,
                'has_signals' => true,
                'has_trading_journal' => true,
                'has_priority_support' => true,
                'has_ad_free' => true,
                'features' => json_encode([
                    'Everything in Monthly',
                    '3-day free trial',
                    'Save 60% vs monthly',
                    'Early access to new features',
                    'VIP community access',
                    'Export analysis reports (PDF)',
                    '24/7 Priority support',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('plans')->insert($plans);
    }
}
