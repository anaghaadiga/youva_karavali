<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPaper extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'subscription_id',
        'pdf_path',
        'month',
        'year'
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer'
    ];

    public function subscription()
    {
        return $this->belongsTo(MasterSubscription::class, 'subscription_id');
    }

    public function getMonthNameAttribute()
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }
}
