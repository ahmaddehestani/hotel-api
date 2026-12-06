<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneReviewSubmissionControls extends Command
{
    protected $signature = 'reviews:prune-submission-controls';

    protected $description = 'Remove expired review submission deduplication and rate-limit records.';

    public function handle(): int
    {
        $now = now();
        $claims = DB::table('review_submission_claims')->where('expires_at', '<=', $now)->delete();
        $limits = DB::table('review_submission_rate_limits')->where('expires_at', '<=', $now)->delete();

        $this->info("Deleted {$claims} expired review claims and {$limits} expired rate-limit rows.");

        return self::SUCCESS;
    }
}
