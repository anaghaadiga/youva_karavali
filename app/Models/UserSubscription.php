<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'subscription_id',
        'referred_by_id',
        'referral_code',
        'subscribed_date',
        'start_date',
        'end_date',
        'price',
        'transaction_id',
        'razorpay_status',
        'status',
        'refer_type',
        'register_type'
    ];

    protected $casts = [
        'subscribed_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2'
    ];

    public function subscription()
    {
        return $this->belongsTo(MasterSubscription::class, 'subscription_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by_id');
    }

    public function isActive()
    {
        return $this->status === 'active' && 
               $this->start_date <= now() && 
               $this->end_date >= now();
    }
    // public function isActive()
    // {
    //     return $this->status === 'active'
    //         && now()->between($this->start_date, $this->end_date);
    // }
}
