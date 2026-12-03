<?php

namespace FrostProof\AutoBackupV1\Filament\Server\Pages;

use App\Models\Server;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use FrostProof\AutoBackupV1\Models\AutoBackupPolicy;
use FrostProof\AutoBackupV1\Models\AutoBackupSetting;

class AutoBackupServer extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'AutoBackup';
    protected static ?string $title = 'Automatic Backups';
    protected string $view = 'autobackup-v1::filament.server.settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) Filament::getTenant()
            && AutoBackupSetting::query()->where('key', 'allow_customer_control')->value('value') !== '0';
    }

    public function mount(): void
    {
        $server = $this->server();
        $policy = AutoBackupPolicy::query()->firstOrNew(['server_id' => $server->id]);

        $this->form->fill([
            'enabled' => (bool) $policy->enabled,
            'frequency' => $policy->frequency ?: ($this->setting('default_frequency', 'daily')),
            'run_at' => $policy->run_at ?: '03:00',
            'retention' => (int) ($policy->retention ?: $this->settingInt('default_retention', 7)),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Toggle::make('enabled')->label('Enable automatic backups'),
            Select::make('frequency')->options(['daily' => 'Daily', 'weekly' => 'Weekly'])->required(),
            TextInput::make('run_at')->label('Backup time (24-hour, panel timezone)')->placeholder('03:00')->regex('/^(?:[01]\d|2[0-3]):[0-5]\d$/')->required(),
            TextInput::make('retention')->numeric()->minValue(1)->maxValue($this->settingInt('maximum_retention', 30))->required(),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $maximum = $this->settingInt('maximum_retention', 30);
        $retention = min($maximum, max(1, (int) $state['retention']));
        $policy = AutoBackupPolicy::query()->firstOrNew(['server_id' => $this->server()->id]);
        $policy->fill([
            'enabled' => (bool) $state['enabled'] && config('autobackup-v1.enabled'),
            'frequency' => $state['frequency'],
            'run_at' => $state['run_at'],
            'retention' => $retention,
            'next_run_at' => now()->startOfMinute(),
        ])->save();

        Notification::make()->title('Automatic backup settings saved')->success()->send();
    }

    private function server(): Server
    {
        $tenant = Filament::getTenant();

        abort_unless($tenant instanceof Server, 403);

        return $tenant;
    }

    private function setting(string $key, string $default): string
    {
        return AutoBackupSetting::query()->where('key', $key)->value('value') ?? $default;
    }

    private function settingInt(string $key, int $default): int
    {
        return (int) (AutoBackupSetting::query()->where('key', $key)->value('value') ?? $default);
    }
}
