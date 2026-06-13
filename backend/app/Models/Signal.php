<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Signal extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'symbol', 'market_type', 'signal_type',
        'entry_price', 'stop_loss', 'take_profit_1', 'take_profit_2', 'take_profit_3',
        'timeframe', 'risk_level', 'risk_reward_ratio', 'analysis',
        'chart_image', 'status', 'result_pips', 'result_percentage',
        'is_premium', 'expires_at', 'closed_at',
    ];

    protected $casts = [
        'entry_price' => 'float',
        'stop_loss' => 'float',
        'take_profit_1' => 'float',
        'take_profit_2' => 'float',
        'take_profit_3' => 'float',
        'risk_reward_ratio' => 'float',
        'result_pips' => 'float',
        'result_percentage' => 'float',
        'is_premium' => 'boolean',
        'expires_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getChartImageUrlAttribute(): ?string
    {
        if (!$this->chart_image) return null;
        return asset('storage/' . $this->chart_image);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' &&
               ($this->expires_at === null || $this->expires_at > now());
    }

    public function getSignalBadgeColorAttribute(): string
    {
        return $this->signal_type === 'buy' ? '#00C853' : '#D50000';
    }
}
