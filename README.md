# AutoBackup V1 1.0.0 for Pelican Panel

Plugin ID: `autobackup-v1`  
Target panel: Pelican `1.0.0-rc.4`  
Database tables: `autobackup_v1_policies`, `autobackup_v1_settings`

## What is included
- Admin page for global enablement, customer controls, and retention defaults.
- Server page for per-server daily/weekly backup settings.
- Scheduler command `autobackup-v1:run`.
- Uses Pelican's native backup initiation/deletion services.

## Database compatibility
The target panel's `servers.id` is `INT UNSIGNED`; this plugin uses `INT UNSIGNED` for `server_id`. It intentionally does not create a foreign key, avoiding the FK creation failure encountered on the target database. The `server_id` column is unique and indexed. The migration uses new, plugin-specific table names and checks for existing tables before creating them.

## Install
Upload the ZIP through Admin > Plugins, then install **AutoBackup V1**. Alternatively, extract the folder `autobackup-v1` into `/var/www/pelican/plugins/` and run `php artisan p:plugin:install autobackup-v1`.

## Important testing note
The package structure, manifest, table naming, migration SQL, and PHP syntax should be checked before production. Backup execution uses Pelican internal backup service classes (`InitiateBackupService` and `DeleteBackupService`), which are not part of the stable plugin API. This package has not been exercised against your live panel, so verify it on a test server before enabling automatic deletion/retention.
