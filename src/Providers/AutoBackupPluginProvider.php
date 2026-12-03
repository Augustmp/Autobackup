<?php

namespace FrostProof\AutoBackupV1\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class AutoBackupV1PluginProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(plugin_path('autobackup-v1', 'config/autobackup.php'), 'autobackup-v1');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(plugin_path('autobackup-v1', 'resources/views'), 'autobackup-v1');
        $this->loadMigrationsFrom(plugin_path('autobackup-v1', 'database/migrations'));

        $this->app->booted(function (): void {
            $this->app->make(Schedule::class)
                ->command('autobackup-v1:run')
                ->everyMinute()
                ->withoutOverlapping();
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                \FrostProof\AutoBackupV1\Console\RunBackupPolicies::class,
            ]);
        }
    }
}
