<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetails extends Model
{
    protected $fillable = [
        'user_id',
        'student_class',
        'student_course',
        'id_card',
        'house_number',
        'place',
        'road',
        'block',
        'village',
        'taluk',
        'district',
        'state',
        'pincode'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAddressAttribute()
    {
        $address = [];
        
        if ($this->house_number) $address[] = $this->house_number;
        if ($this->place) $address[] = $this->place;
        if ($this->road) $address[] = $this->road;
        if ($this->block) $address[] = $this->block;
        if ($this->village) $address[] = $this->village;
        if ($this->taluk) $address[] = $this->taluk;
        if ($this->district) $address[] = $this->district;
        if ($this->state) $address[] = $this->state;
        if ($this->pincode) $address[] = $this->pincode;
        
        return implode(', ', $address);
    }
}
