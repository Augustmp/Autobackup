<?php

namespace FrostProof\AutoBackupV1\Models;

use Illuminate\Database\Eloquent\Model;

class AutoBackupPolicy extends Model
{
    protected $table = 'autobackup_v1_policies';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'ignored_files' => 'array',
            'next_run_at' => 'datetime',
            'last_run_at' => 'datetime',
        ];
    }
}
