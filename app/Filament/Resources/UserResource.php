<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Donatur';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?string $slug = 'users';

    // ----------------------------------------------------------------------
    // FORM SECTION
    // ----------------------------------------------------------------------
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Detail Donatur')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->disabled()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('email')
                        ->label('Alamat Email')
                        ->disabled()
                        ->columnSpanFull(),

                    Forms\Components\DateTimePicker::make('created_at')
                        ->label('Tanggal Daftar')
                        ->disabled()
                        ->displayFormat('d M Y, H:i'),
                ])
                ->columns(2),
        ]);
    }

    // ----------------------------------------------------------------------
    // TABLE SECTION
    // ----------------------------------------------------------------------
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nama disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('donations_count')
                    ->counts('donations')
                    ->label('Jumlah Donasi')
                    ->sortable()
                    ->badge(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->tooltip('Lihat Detail Donatur'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada Donatur')
            ->emptyStateDescription('Data donatur akan muncul setelah ada pengguna melakukan donasi.');
    }

    // ----------------------------------------------------------------------
    // RELATION SECTION
    // ----------------------------------------------------------------------
    public static function getRelations(): array
    {
        return [];
    }

    // ----------------------------------------------------------------------
    // PAGE SECTION
    // ----------------------------------------------------------------------
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'edit'  => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    // ----------------------------------------------------------------------
    // QUERY SCOPE
    // ----------------------------------------------------------------------
    public static function getEloquentQuery(): Builder
    {
        // Menampilkan hanya user dengan role "Donatur"
        return parent::getEloquentQuery()->role('Donatur');
    }
}
