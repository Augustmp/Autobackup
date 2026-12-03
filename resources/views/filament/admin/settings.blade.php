<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Provider backup policy</h2>
            <p class="mt-1 text-sm text-gray-500">Set the defaults and limits available to server owners.</p>
            <div class="mt-5 space-y-4">{{ $this->form }}</div>
        </div>
        <x-filament::button type="submit">Save settings</x-filament::button>
    </form>
</x-filament-panels::page>
