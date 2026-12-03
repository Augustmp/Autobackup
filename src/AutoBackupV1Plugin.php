<?php

namespace FrostProof\AutoBackupV1;

use Filament\Panel;
use Filament\Contracts\Plugin;
use FrostProof\AutoBackupV1\Filament\Admin\Pages\AutoBackupAdmin;
use FrostProof\AutoBackupV1\Filament\Server\Pages\AutoBackupServer;

class AutoBackupV1Plugin implements Plugin
{
    public function getId(): string
    {
        return 'autobackup-v1';
    }

    public function register(Panel $panel): void
    {
        if ($panel->getId() === 'admin') {
            $panel->pages([AutoBackupAdmin::class]);
        }

        if ($panel->getId() === 'server') {
            $panel->pages([AutoBackupServer::class]);
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
