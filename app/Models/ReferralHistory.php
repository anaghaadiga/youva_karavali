<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralHistory extends Model
{
    protected $fillable = [
        'user_id',
        'offline_subscriber_id',
        'referred_by_id',
        'code',
        'referred_date',
        'payment_status',
        'refer_type',
    ];

    protected $casts = [
        'referred_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offlineSubscriber()
    {
        return $this->belongsTo(OfflineSubscriber::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }
}


