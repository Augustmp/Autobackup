<?php

namespace FrostProof\AutoBackupV1\Filament\Admin\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use FrostProof\AutoBackupV1\Models\AutoBackupSetting;

class AutoBackupAdmin extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'AutoBackup';
    protected static ?string $title = 'AutoBackup Settings';
    protected string $view = 'autobackup-v1::filament.admin.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'enabled' => $this->setting('enabled', '1') === '1',
            'default_frequency' => $this->setting('default_frequency', 'daily'),
            'default_retention' => (int) $this->setting('default_retention', '7'),
            'maximum_retention' => (int) $this->setting('maximum_retention', '30'),
            'allow_customer_control' => $this->setting('allow_customer_control', '1') === '1',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Toggle::make('enabled')->label('Enable AutoBackup globally'),
            Toggle::make('allow_customer_control')->label('Allow server owners to manage their backup policies'),
            Select::make('default_frequency')->options(['daily' => 'Daily', 'weekly' => 'Weekly'])->required(),
            TextInput::make('default_retention')->numeric()->minValue(1)->maxValue(30)->required(),
            TextInput::make('maximum_retention')->numeric()->minValue(1)->maxValue(365)->required(),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            AutoBackupSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value],
            );
        }

        Notification::make()->title('AutoBackup settings saved')->success()->send();
    }

    private function setting(string $key, string $default): string
    {
        return AutoBackupSetting::query()->where('key', $key)->value('value') ?? $default;
    }
}
