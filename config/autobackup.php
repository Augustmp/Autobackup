<?php

return [
    'enabled' => env('AUTOBACKUP_ENABLED', true),
    'default_frequency' => env('AUTOBACKUP_FREQUENCY', 'daily'),
    'default_retention' => (int) env('AUTOBACKUP_RETENTION', 7),
    'maximum_retention' => (int) env('AUTOBACKUP_MAX_RETENTION', 30),
    'schedule' => env('AUTOBACKUP_SCHEDULE', 'everyMinute'),
];
