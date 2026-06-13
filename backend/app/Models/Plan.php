<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'currency',
        'interval', 'interval_count', 'daily_analyses_limit',
        'has_advanced_analysis', 'has_signals', 'has_trading_journal',
        'has_priority_support', 'has_ad_free', 'features',
        'is_popular', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price' => 'float',
        'features' => 'array',
        'has_advanced_analysis' => 'boolean',
        'has_signals' => 'boolean',
        'has_trading_journal' => 'boolean',
        'has_priority_support' => 'boolean',
        'has_ad_free' => 'boolean',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function isUnlimited(): bool
    {
        return $this->daily_analyses_limit === -1;
    }

    public function isFree(): bool
    {
        return $this->price == 0;
    }
}
