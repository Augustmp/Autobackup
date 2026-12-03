<?php

namespace FrostProof\AutoBackupV1\Console;

use FrostProof\AutoBackupV1\Services\PolicyRunner;
use Illuminate\Console\Command;

class RunBackupPolicies extends Command
{
    protected $signature = 'autobackup-v1:run';
    protected $description = 'Run due AutoBackup policies';

    public function handle(PolicyRunner $runner): int
    {
        if (!config('autobackup-v1.enabled')) {
            $this->info('AutoBackup is disabled globally.');
            return self::SUCCESS;
        }

        $count = $runner->runDue();
        $this->info("Processed {$count} due AutoBackup policy/policies.");

        return self::SUCCESS;
    }
}
