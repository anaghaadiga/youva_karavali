<?php

namespace App\Console\Commands;

use App\Models\Competition;
use Illuminate\Console\Command;

class UpdateCompetitionSubmissionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'competitions:update-submission-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update submission status for all competitions based on their start and end dates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating competition submission statuses...');

        $competitions = Competition::all();
        $updated = 0;

        foreach ($competitions as $competition) {
            $oldSubmission = $competition->submission_status;
            $oldStatus = $competition->status;
        
            $competition->updateSubmissionStatus();
        
            if ($competition->isDirty()) {
                $competition->save();
                $this->line("Updated '{$competition->title}' 
                    → Status: {$oldStatus} → {$competition->status}, 
                    Submission: {$oldSubmission} → {$competition->submission_status}");
            }
        }

        $this->info("Updated {$updated} competitions out of {$competitions->count()} total competitions.");
        
        return Command::SUCCESS;
    }
}