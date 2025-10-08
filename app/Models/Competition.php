<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'target_role',
        'status',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Boot method to handle automatic submission status updates
     */
    protected static function boot()
    {
        parent::boot();

        // Update submission status when model is saved
        static::saving(function ($competition) {
            $competition->updateSubmissionStatus();
        });

        // Update submission status when dates are updated
        static::updated(function ($competition) {
            if ($competition->isDirty(['start_date', 'end_date', 'status'])) {
                $competition->updateSubmissionStatus();
            }
        });
    }

    /**
     * Get all submissions for this competition
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(CompetitionSubmission::class);
    }

    /**
     * Check if competition is currently active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if submissions are currently open
     */
    public function isSubmissionOpen(): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        $now = Carbon::now()->startOfDay();
        
        // Check if current date is between start_date and end_date
        if ($this->start_date && $this->end_date) {
            $startDate = Carbon::parse($this->start_date)->startOfDay();
            $endDate = Carbon::parse($this->end_date)->endOfDay();
            
            return $now->between($startDate, $endDate);
        }

        return false;
    }

    /**
     * Get the current submission status based on dates
     */
    public function getCurrentSubmissionStatus(): string
    {
        $now = now()->startOfDay();

        if ($this->start_date && $this->end_date) {
            $startDate = Carbon::parse($this->start_date)->startOfDay();
            $endDate = Carbon::parse($this->end_date)->endOfDay();

            if ($now->between($startDate, $endDate)) {
                return 'open';
            }
            if ($now->lt($startDate)) {
                return 'upcoming';
            }
            return 'closed';
        }

        return 'closed';
    }

    /**
     * Update the submission status based on current dates and status
     */
    public function updateSubmissionStatus(): void
    {
        $newStatus = $this->getCurrentSubmissionStatus();

        if ($this->submission_status !== $newStatus) {
            $this->submission_status = $newStatus; 
        }

        // update main status
        $this->status = $newStatus === 'open' ? 'active' : 'inactive';
    }


    /**
     * Check if user can submit to this competition
     */
    public function canUserSubmit(User $user): bool
    {
        // Eligible if student OR has an active subscription
        $isStudent = $user->hasAnyRole(['above_puc', 'below_puc']);
        $isSubscriber = $user->activeSubscriptions()->exists();

        if (!$isStudent && !$isSubscriber) {
            return false;
        }

        // Check if submission is open
        if (!$this->isSubmissionOpen()) {
            return false;
        }

        // Check if submission limit has been reached (15 submissions max)
        if ($this->hasReachedSubmissionLimit()) {
            return false;
        }

        return true;
    }

    /**
     * Check if the competition has reached the submission limit (15 submissions)
     */
    public function hasReachedSubmissionLimit(): bool
    {
        return $this->submissions()->count() >= 15;
    }

    /**
     * Get the number of submissions for this competition
     */
    public function getSubmissionCount(): int
    {
        return $this->submissions()->count();
    }

    /**
     * Get the remaining submission slots
     */
    public function getRemainingSubmissions(): int
    {
        return max(0, 15 - $this->getSubmissionCount());
    }

    /**
     * Check if user has the required role for this competition
     */
    public function userHasRequiredRole(User $user): bool
    {
        // Allow only students with appropriate roles to submit
        if ($this->target_role === 'both') {
            // Both student audiences: allow either 'above_puc' or 'below_puc'
            return $user->hasAnyRole(['above_puc', 'below_puc', 'subscriber']);
        }

        // Assuming roles are stored as 'above_puc' and 'below_puc'
        return $user->hasAnyRole(['above_puc', 'below_puc', 'subscriber']);
    }

    /**
     * Get competitions visible to all users (active competitions)
     */
    public static function getVisibleCompetitions()
    {
        // Only show competitions that are currently open (not past end date)
        return self::where('status', 'active')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '>=', now()->startOfDay())
            ->orderBy('start_date', 'desc')
            ->get();
    }

    /**
     * Get competitions where user can submit
     */
    public static function getSubmittableCompetitions(User $user)
    {
        return self::where('status', 'active')
            ->where('submission_status', 'open')
            ->where(function ($query) use ($user) {
                $query->where('target_role', 'both')
                    ->orWhere('target_role', $user->getRoleNames()->first());
            })
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('start_date', 'desc')
            ->get();
    }
}
