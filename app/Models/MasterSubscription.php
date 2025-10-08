<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSubscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'display_end_date',
        'price',
        'type',
        'notes',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'display_end_date' => 'date',
        'price' => 'decimal:2'
    ];

    public function papers()
    {
        return $this->hasMany(SubscriptionPaper::class, 'subscription_id');
    }

    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class, 'subscription_id');
    }

    public function offlineSubscribers()
    {
        return $this->hasMany(OfflineSubscriber::class, 'master_sub_id');
    }
}
