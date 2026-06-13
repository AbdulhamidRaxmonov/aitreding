<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'role',
        'status',
        'fcm_token',
        'device_type',
        'language',
        'free_analyses_used',
        'free_analyses_reset_date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'free_analyses_reset_date' => 'date',
        'password' => 'hashed',
    ];

    // Relationships
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->orderBy('ends_at', 'desc');
    }

    public function chartAnalyses()
    {
        return $this->hasMany(ChartAnalysis::class);
    }

    public function tradingJournals()
    {
        return $this->hasMany(TradingJournal::class);
    }

    public function watchlist()
    {
        return $this->hasMany(Watchlist::class);
    }

    // Helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPremium(): bool
    {
        return $this->activeSubscription !== null;
    }

    public function canAnalyze(): bool
    {
        if ($this->isPremium()) return true;

        // Reset daily count if new day
        if ($this->free_analyses_reset_date !== today()) {
            $this->update([
                'free_analyses_used' => 0,
                'free_analyses_reset_date' => today(),
            ]);
        }

        $limit = (int) setting('free_daily_analyses', 3);
        return $this->free_analyses_used < $limit;
    }

    public function remainingFreeAnalyses(): int
    {
        if ($this->isPremium()) return -1;

        if ($this->free_analyses_reset_date !== today()) {
            return (int) setting('free_daily_analyses', 3);
        }

        $limit = (int) setting('free_daily_analyses', 3);
        return max(0, $limit - $this->free_analyses_used);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) return null;
        if (str_starts_with($this->avatar, 'http')) return $this->avatar;
        return asset('storage/' . $this->avatar);
    }
}
