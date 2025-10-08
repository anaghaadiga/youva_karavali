<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfflineSubscriber extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'master_sub_id',
        'referral_code',
        'transaction_id',
        'payment_status',
        'paid_date',
    ];

    protected $casts = [
        'paid_date' => 'datetime',
    ];

    public function subscription()
    {
        return $this->belongsTo(MasterSubscription::class, 'master_sub_id');
    }

    public function histories()
    {
        return $this->hasMany(OfflineSubscriberHistory::class, 'off_sub_id');
    }
}


