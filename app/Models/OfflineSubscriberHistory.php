<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfflineSubscriberHistory extends Model
{
    protected $fillable = [
        'off_sub_id',
        'type',
        'sent_date',
    ];

    protected $casts = [
        'sent_date' => 'datetime',
    ];

    public function offlineSubscriber()
    {
        return $this->belongsTo(OfflineSubscriber::class, 'off_sub_id');
    }
}


