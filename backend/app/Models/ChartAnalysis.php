<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartAnalysis extends Model
{
    use SoftDeletes;

    protected $table = 'chart_analyses';

    protected $fillable = [
        'user_id', 'image_path', 'original_filename', 'market_type',
        'symbol', 'timeframe', 'trade_type', 'signal', 'confidence_score',
        'summary', 'trend_analysis', 'support_resistance', 'patterns_detected',
        'indicators_analysis', 'entry_points', 'exit_points', 'stop_loss',
        'take_profit', 'risk_reward_ratio', 'recommendation', 'full_analysis',
        'status', 'error_message', 'tokens_used', 'is_premium_analysis',
    ];

    protected $casts = [
        'full_analysis' => 'array',
        'confidence_score' => 'float',
        'is_premium_analysis' => 'boolean',
        'tokens_used' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }

    public function getSignalColorAttribute(): string
    {
        return match($this->signal) {
            'strong_buy' => '#00C853',
            'buy'        => '#69F0AE',
            'neutral'    => '#FFD740',
            'sell'       => '#FF6D00',
            'strong_sell'=> '#D50000',
            default      => '#9E9E9E',
        };
    }

    public function getSignalLabelAttribute(): string
    {
        return match($this->signal) {
            'strong_buy'  => 'Strong Buy',
            'buy'         => 'Buy',
            'neutral'     => 'Neutral',
            'sell'        => 'Sell',
            'strong_sell' => 'Strong Sell',
            default       => 'Analyzing...',
        };
    }
}
