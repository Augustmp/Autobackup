<?php

namespace FrostProof\AutoBackupV1\Models;

use Illuminate\Database\Eloquent\Model;

class AutoBackupSetting extends Model
{
    protected $table = 'autobackup_v1_settings';

    protected $guarded = ['id'];
}
