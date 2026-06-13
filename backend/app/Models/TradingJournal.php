<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TradingJournal extends Model
{
    use SoftDeletes;

    protected $table = 'trading_journal';

    protected $fillable = [
        'user_id', 'symbol', 'market_type', 'trade_type',
        'entry_price', 'exit_price', 'quantity', 'stop_loss',
        'take_profit', 'profit_loss', 'profit_loss_percentage',
        'timeframe', 'notes', 'screenshot', 'emotion',
        'outcome', 'strategy', 'opened_at', 'closed_at',
    ];

    protected $casts = [
        'entry_price' => 'float',
        'exit_price' => 'float',
        'quantity' => 'float',
        'stop_loss' => 'float',
        'take_profit' => 'float',
        'profit_loss' => 'float',
        'profit_loss_percentage' => 'float',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isProfit(): bool
    {
        return ($this->profit_loss ?? 0) > 0;
    }
}
