<?php

namespace App\Console\Commands;

use App\Services\ExaminationAttemptService;
use Illuminate\Console\Command;

class FinalizeExpiredExaminationAttempts extends Command
{
    protected $signature = 'examinations:finalize-expired';

    protected $description = 'Finalize in-progress examinations whose server deadlines have passed';

    public function handle(ExaminationAttemptService $service): int
    {
        $count = $service->finalizeExpiredBatch();
        $this->info("Finalized {$count} expired examination attempt(s).");

        return self::SUCCESS;
    }
}
