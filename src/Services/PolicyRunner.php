<?php

namespace FrostProof\AutoBackupV1\Services;

use App\Models\Server;
use App\Services\Backups\InitiateBackupService;
use FrostProof\AutoBackupV1\Models\AutoBackupPolicy;
use Illuminate\Support\Facades\Log;
use Throwable;

class PolicyRunner
{
    public function runDue(): int
    {
        $globallyEnabled = \FrostProof\AutoBackupV1\Models\AutoBackupSetting::query()
            ->where('key', 'enabled')->value('value');

        if ($globallyEnabled === '0') {
            return 0;
        }

        $processed = 0;

        AutoBackupPolicy::query()
            ->where('enabled', true)
            ->whereNotNull('next_run_at')
            ->where('next_run_at', '<=', now())
            ->orderBy('next_run_at')
            ->chunkById(50, function ($policies) use (&$processed): void {
                foreach ($policies as $policy) {
                    $processed++;
                    $this->runOne($policy);
                }
            });

        return $processed;
    }

    private function runOne(AutoBackupPolicy $policy): void
    {
        // Atomic claim prevents overlapping scheduler workers from duplicating a run.
        $claimed = AutoBackupPolicy::query()
            ->whereKey($policy->id)
            ->where('next_run_at', '<=', now())
            ->update(['next_run_at' => $this->nextRun($policy)->toDateTimeString()]);

        if (!$claimed) {
            return;
        }

        try {
            /** @var Server|null $server */
            $server = Server::query()->find($policy->server_id);
            if (!$server || $server->isSuspended() || !$server->isInstalled()) {
                throw new \RuntimeException('Server is unavailable, suspended, or not installed.');
            }

            // Uses Pelican's own backup initiation service so Wings and the
            // configured local/S3 backup adapter perform the actual backup.
            app(InitiateBackupService::class)
                ->setIsScheduled(true)
                ->setIsLocked(false)
                ->setIgnoredFiles($policy->ignored_files)
                ->handle($server, 'AutoBackup ' . now()->format('Y-m-d H:i'));

            $policy->forceFill([
                'last_run_at' => now(),
                'last_status' => 'started',
                'last_error' => null,
            ])->save();

            $this->prune($server, (int) $policy->retention);
        } catch (Throwable $exception) {
            $policy->forceFill([
                'last_run_at' => now(),
                'last_status' => 'failed',
                'last_error' => mb_substr($exception->getMessage(), 0, 4000),
            ])->save();

            Log::error('AutoBackup policy failed', [
                'policy_id' => $policy->id,
                'server_id' => $policy->server_id,
                'exception' => $exception,
            ]);
        }
    }

    private function prune(Server $server, int $retention): void
    {
        // Never delete locked backups. Keep newest N unlocked backups.
        $backups = $server->backups()
            ->where('is_locked', false)
            ->where('is_successful', true)
            ->orderByDesc('created_at')
            ->get();

        foreach ($backups->slice(max(0, $retention)) as $backup) {
            app(\App\Services\Backups\DeleteBackupService::class)->handle($backup);
        }
    }

    private function nextRun(AutoBackupPolicy $policy): \Illuminate\Support\Carbon
    {
        $time = explode(':', $policy->run_at ?: '03:00');
        $hour = (int) ($time[0] ?? 3);
        $minute = (int) ($time[1] ?? 0);
        $next = now()->setTime($hour, $minute, 0);

        if ($next->lessThanOrEqualTo(now())) {
            $next->addDay();
        }

        if ($policy->frequency === 'weekly') {
            while ($next->dayOfWeek !== 1) {
                $next->addDay();
            }
        }

        return $next;
    }
}
