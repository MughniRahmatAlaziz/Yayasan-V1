<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerResource\Pages;
use App\Models\Volunteer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VolunteerResource extends Resource
{
    protected static ?string $model = Volunteer::class;
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Relawan';
    protected static ?string $modelLabel = 'Relawan';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';


    /**
     * Form konfigurasi untuk halaman edit/detail relawan.
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama')
                ->disabled(),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->disabled(),

            Forms\Components\TextInput::make('phone')
                ->label('No. Telepon')
                ->disabled(),

            Forms\Components\Textarea::make('reason')
                ->label('Alasan Bergabung')
                ->columnSpanFull()
                ->disabled(),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'new' => 'Baru',
                    'contacted' => 'Sudah Dihubungi',
                    'accepted' => 'Diterima',
                ])
                ->required(),
        ]);
    }

    /**
     * Konfigurasi tabel data relawan.
     */
    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')
                ->label('Nama')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('email')
                ->label('Email')
                ->searchable(),

            Tables\Columns\TextColumn::make('phone')
                ->label('No. Telepon'),

            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'primary' => fn($state) => $state === 'new',
                    'warning' => fn($state) => $state === 'contacted',
                    'success' => fn($state) => $state === 'accepted',
                ])
                ->formatStateUsing(fn($state) => match ($state) {
                    'new' => 'Baru',
                    'contacted' => 'Sudah Dihubungi',
                    'accepted' => 'Diterima',
                    default => ucfirst($state),
                }),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal Daftar')
                ->dateTime('d M Y H:i')
                ->sortable(),
        ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * Halaman yang tersedia untuk resource ini.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVolunteers::route('/'),
            'edit' => Pages\EditVolunteer::route('/{record}/edit'),
        ];
    }

    /**
     * Query default model.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
