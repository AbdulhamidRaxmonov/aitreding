<?php

namespace App\Http\Controllers\API;

use App\Models\AppSetting;
use Illuminate\Http\JsonResponse;

class AppController extends BaseApiController
{
    public function settings(): JsonResponse
    {
        $settings = AppSetting::whereIn('key', [
            'app_name', 'app_version', 'maintenance_mode',
            'free_daily_analyses', 'enable_signals', 'enable_journal',
            'android_force_update_version', 'ios_force_update_version',
            'play_store_url', 'app_store_url',
            'privacy_policy_url', 'terms_url', 'support_email',
        ])->pluck('value', 'key');

        return $this->success($settings);
    }
}
