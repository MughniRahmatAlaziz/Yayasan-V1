<?php

namespace App\Filament\Resources;

use App\Models\Subscriber;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Resources\SubscriberResource\Pages;

class SubscriberResource extends Resource
{
    protected static ?string $model = Subscriber::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Subscriber';
    protected static ?string $navigationGroup = 'Manajemen Kontak';
    protected static ?string $slug = 'subscribers';

    // ------------------------------------------------------------
    // FORM SECTION
    // ------------------------------------------------------------
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Detail Subscriber')
                ->schema([
                    Forms\Components\TextInput::make('email')
                        ->label('Alamat Email')
                        ->email()
                        ->disabled()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    // ------------------------------------------------------------
    // TABLE SECTION
    // ------------------------------------------------------------
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->label('Alamat Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada subscriber')
            ->emptyStateDescription('Belum ada pengguna yang berlangganan newsletter Anda.');
    }

    // ------------------------------------------------------------
    // RELATION SECTION
    // ------------------------------------------------------------
    public static function getRelations(): array
    {
        return [];
    }

    // ------------------------------------------------------------
    // PAGE SECTION
    // ------------------------------------------------------------
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscribers::route('/'),
        ];
    }
}
