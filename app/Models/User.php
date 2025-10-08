<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    use HasApiTokens;
    use HasRoles;


    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use Notifiable;

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'referral_code',
        'referred_by',
        'status',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return true;
    }

    /** @return Collection<int,Team> */
    public function getTenants(Panel $panel): Collection
    {
        return Team::all();
    }

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function activeSubscriptions()
    {
        return $this->subscriptions()->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    public function onlineSubscriptions()
    {
        return $this->subscriptions()->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->whereHas('subscription', function ($q) {
                $q->where('type', 'online');
            });
    }

    public function offlineSubscriptions()
    {
        return $this->subscriptions()->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->whereHas('subscription', function ($q) {
                $q->where('type', 'offline');
            });
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function competitionSubmissions()
    {
        return $this->hasMany(CompetitionSubmission::class);
    }

    public function userDetails()
    {
        return $this->hasOne(UserDetails::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referredUsers()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referralHistories()
    {
        return $this->hasMany(ReferralHistory::class);
    }

    public static function generateReferralCode($name, $phone)
{
    // Take first 2 letters of name (uppercase)
    $prefix = strtoupper(substr($name, 0, 2));

    // Take last 4 digits of phone
    $phonePart = substr(preg_replace('/\D/', '', $phone), -4);

    // Random 2-digit number
    $random = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT);

    // Build code: YK + name + phone + random
    $code = 'YK' . $prefix . $phonePart . $random;

    // Ensure 8 characters (if you want strictly 8)
    // If longer than 8, trim
    return substr($code, 0, 8);
}

}
