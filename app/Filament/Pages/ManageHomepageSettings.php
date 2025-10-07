<?php

namespace App\Filament\Pages;

use App\Settings\HomepageSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHomepageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Homepage Settings';
    protected static ?string $navigationGroup = 'Settings';
    protected static string $view = 'filament.pages.manage-homepage-settings';

    public ?array $data = [];
    protected HomepageSettings $settings;

    public function mount(): void
    {
        $this->settings = app(HomepageSettings::class);
        $this->form->fill($this->settings->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Hero Section')
                    ->description('Pengaturan untuk bagian paling atas di halaman utama.')
                    ->schema([
                        Forms\Components\TextInput::make('hero_title')->label('Judul Hero'),
                        Forms\Components\Textarea::make('hero_subtitle')->label('Subjudul Hero'),
                        Forms\Components\TextInput::make('hero_button_text')->label('Teks Tombol Hero'),
                        Forms\Components\TextInput::make('hero_button_url')->label('URL Tombol Hero (link)')->url(),
                        Forms\Components\FileUpload::make('hero_image')->label('Gambar Latar Hero')->image()->disk('public')->directory('settings'),
                    ])
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        // Ambil lagi instance settings sebelum digunakan
        $this->settings = app(HomepageSettings::class); // <-- TAMBAHKAN INI

        $data = $this->form->getState();
        $this->settings->fill($data);
        $this->settings->save();

        Notification::make()
            ->title(__('filament-panels::resources/pages/edit-record.notifications.saved.title'))
            ->success()
            ->send();
    }
}
