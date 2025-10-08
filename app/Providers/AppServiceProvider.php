<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use App\Models\MasterSubscription;
use App\Models\Competition;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Model::unguard();

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        // Refresh active subscription plans by type on each request
        foreach (['online','offline'] as $type) {
            DB::transaction(function () use ($type) {
                MasterSubscription::where('type', $type)
                    ->where('status', 'Active')
                    ->whereNotNull('display_end_date')
                    ->where('display_end_date', '<', now()->toDateString())
                    ->update(['status' => 'Inactive']);

                $active = MasterSubscription::where('type', $type)
                    ->where('status', 'Active')
                    ->first();

                if (!$active) {
                    $next = MasterSubscription::where('type', $type)
                        ->where('status', 'Inactive')
                        ->where(function ($q) {
                            $q->whereNull('display_end_date')
                              ->orWhere('display_end_date', '<=', now()->toDateString());
                        })
                        ->orderBy('start_date', 'asc')
                        ->first();

                    if ($next) {
                        $next->update(['status' => 'Active']);
                        $active = $next;
                    }
                }

                if ($active) {
                    MasterSubscription::where('type', $type)
                        ->where('id', '!=', $active->id)
                        ->where('status', 'Active')
                        ->update(['status' => 'Inactive']);
                }
            });
        }

        // Update competitions submission/status based on dates on each request
        // Ensures ended competitions are marked inactive and not shown
        Competition::query()->chunkById(200, function ($chunk) {
            foreach ($chunk as $competition) {
                $oldStatus = $competition->status;
                $oldSubmission = $competition->submission_status;
                $competition->updateSubmissionStatus();

                if ($competition->isDirty(['status', 'submission_status'])) {
                    $competition->save();
                }
            }
        });
    }
}
