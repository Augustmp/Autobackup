# AutoBackup V1 install

1. Upload `autobackup-v1-1.0.0.zip` through Admin > Plugins.
2. Install the plugin named **AutoBackup V1** (ID `autobackup-v1`).
3. Confirm the status is enabled.
4. Check tables `autobackup_v1_policies` and `autobackup_v1_settings` exist.

CLI alternative:
```bash
cd /var/www/pelican
php artisan p:plugin:install autobackup-v1
```

Do not delete or rename the previous `autobackup_policies_recovery` table. This new plugin uses separate tables.
