<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Automatic backup schedule</h2>
            <p class="mt-1 text-sm text-gray-500">Choose when Pelican should create backups for this server. Times use the panel timezone.</p>
            <div class="mt-5 space-y-4">{{ $this->form }}</div>
        </div>
        <x-filament::button type="submit">Save backup schedule</x-filament::button>
    </form>
    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
        <h3 class="font-semibold">Backup history</h3>
        <p class="mt-1 text-sm text-gray-500">Use the server's existing Backups tab to view, download, lock, and restore backups. AutoBackup creates backups through Pelican's native backup system.</p>
    </div>
</x-filament-panels::page>
