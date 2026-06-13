<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'TradeBuddy AI', 'type' => 'string', 'group' => 'general', 'description' => 'Application name'],
            ['key' => 'app_version', 'value' => '1.0.0', 'type' => 'string', 'group' => 'general', 'description' => 'Current app version'],
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'general', 'description' => 'Enable maintenance mode'],
            ['key' => 'free_daily_analyses', 'value' => '3', 'type' => 'integer', 'group' => 'limits', 'description' => 'Free plan daily analyses limit'],
            ['key' => 'ai_model', 'value' => 'gpt-4o', 'type' => 'string', 'group' => 'ai', 'description' => 'OpenAI model to use'],
            ['key' => 'ai_max_tokens', 'value' => '2000', 'type' => 'integer', 'group' => 'ai', 'description' => 'Max tokens for AI response'],
            ['key' => 'enable_signals', 'value' => '1', 'type' => 'boolean', 'group' => 'features', 'description' => 'Enable trading signals feature'],
            ['key' => 'enable_journal', 'value' => '1', 'type' => 'boolean', 'group' => 'features', 'description' => 'Enable trading journal feature'],
            ['key' => 'enable_push_notifications', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications', 'description' => 'Enable push notifications'],
            ['key' => 'android_force_update_version', 'value' => '1.0.0', 'type' => 'string', 'group' => 'updates', 'description' => 'Min Android version required'],
            ['key' => 'ios_force_update_version', 'value' => '1.0.0', 'type' => 'string', 'group' => 'updates', 'description' => 'Min iOS version required'],
            ['key' => 'play_store_url', 'value' => 'https://play.google.com/store/apps/details?id=com.tradebuddy.ai.trading', 'type' => 'string', 'group' => 'updates', 'description' => 'Google Play Store URL'],
            ['key' => 'app_store_url', 'value' => 'https://apps.apple.com/app/tradebuddy-ai', 'type' => 'string', 'group' => 'updates', 'description' => 'Apple App Store URL'],
            ['key' => 'support_email', 'value' => 'support@tradebuddy.ai', 'type' => 'string', 'group' => 'support', 'description' => 'Support email address'],
            ['key' => 'privacy_policy_url', 'value' => 'https://tradebuddy.ai/privacy', 'type' => 'string', 'group' => 'legal', 'description' => 'Privacy policy URL'],
            ['key' => 'terms_url', 'value' => 'https://tradebuddy.ai/terms', 'type' => 'string', 'group' => 'legal', 'description' => 'Terms of service URL'],
        ];

        foreach ($settings as $setting) {
            DB::table('app_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
