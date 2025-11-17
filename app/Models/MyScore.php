<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'score',
        'total_referrals',
        'total_view',
        'earnings_summary',
        'payout_details',
        'active_plans',
        'status',
        'joined_at'
    ];

    protected $casts = [
        'earnings_summary' => 'array',
        'payout_details' => 'array',
        'active_plans' => 'array',
        'joined_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper method to check if user can withdraw
    public function canWithdraw()
    {
        $availableBalance = $this->earnings_summary['available'] ?? 0;
        return $availableBalance >= 100;
    }

    // Helper method to get available balance
    public function getAvailableBalance()
    {
        return $this->earnings_summary['available'] ?? 0;
    }
}