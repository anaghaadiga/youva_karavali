<?php

namespace App\Services;

use App\Models\MasterSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionPlanService
{
    /**
     * Ensure only one active plan per type and roll to next when display_end_date passes.
     */
    public function refreshActivePlan(string $type): ?MasterSubscription
    {
        return DB::transaction(function () use ($type) {
            // Deactivate any active plans past display_end_date
            MasterSubscription::where('type', $type)
                ->where('status', 'Active')
                ->whereNotNull('display_end_date')
                ->where('display_end_date', '<', now()->toDateString())
                ->update(['status' => 'Inactive']);

            // If no active plan exists, activate the next eligible plan
            $activePlan = MasterSubscription::where('type', $type)
                ->where('status', 'Active')
                ->first();

            if (!$activePlan) {
                $nextPlan = MasterSubscription::where('type', $type)
                    ->where('status', 'Inactive')
                    ->where(function ($q) {
                        $q->whereNull('display_end_date')
                          ->orWhere('display_end_date', '<=', now()->toDateString());
                    })
                    ->orderBy('start_date', 'asc')
                    ->first();

                if ($nextPlan) {
                    $nextPlan->update(['status' => 'Active']);
                    $activePlan = $nextPlan;
                }
            }

            // Guarantee only one Active per type
            if ($activePlan) {
                MasterSubscription::where('type', $type)
                    ->where('id', '!=', $activePlan->id)
                    ->where('status', 'Active')
                    ->update(['status' => 'Inactive']);
            }

            return $activePlan;
        });
    }
}


