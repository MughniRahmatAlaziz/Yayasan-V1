<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BankAccountResource\Pages;
use App\Models\BankAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BankAccountResource extends Resource
{
    protected static ?string $model = BankAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Manajemen Keuangan';
    protected static ?string $modelLabel = 'Rekening Bank';
    protected static ?string $pluralModelLabel = 'Rekening Bank';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Rekening')
                ->description('Masukkan detail rekening yang digunakan untuk transaksi atau donasi.')
                ->schema([
                    Forms\Components\TextInput::make('bank_name')
                        ->label('Nama Bank')
                        ->placeholder('Contoh: BCA, BNI, Mandiri')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('account_holder_name')
                        ->label('Nama Pemilik Rekening')
                        ->placeholder('Contoh: Yayasan Peduli Negeri')
                        ->required()
                        ->maxLength(150),

                    Forms\Components\TextInput::make('account_number')
                        ->label('Nomor Rekening')
                        ->placeholder('Contoh: 1234567890')
                        ->required()
                        ->numeric()
                        ->maxLength(30),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktifkan Rekening')
                        ->helperText('Hanya rekening aktif yang akan tampil di halaman donasi.')
                        ->default(true),
                ])
                ->columns(2)
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bank_name')
                    ->label('Bank')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-building-library')
                    ->iconPosition('before')
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('account_number')
                    ->label('No. Rekening')
                    ->copyable()
                    ->copyMessage('Nomor rekening disalin!')
                    ->copyMessageDuration(1500)
                    ->searchable(),

                Tables\Columns\TextColumn::make('account_holder_name')
                    ->label('Atas Nama')
                    ->searchable()
                    ->limit(25),

                Tables\Columns\BadgeColumn::make('is_active')
                    ->label('Status')
                    ->colors([
                        'success' => fn($state): bool => $state === true,
                        'danger' => fn($state): bool => $state === false,
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => fn($state): bool => $state === true,
                        'heroicon-o-x-circle' => fn($state): bool => $state === false,
                    ])
                    ->formatStateUsing(fn($state): string => $state ? 'Aktif' : 'Nonaktif'),

            ])
            ->defaultSort('bank_name')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
            ])
            ->emptyStateHeading('Belum ada data rekening')
            ->emptyStateDescription('Tambahkan data rekening bank untuk transaksi atau donasi.')
            ->emptyStateIcon('heroicon-o-banknotes')
            ->striped()
            ->paginated([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBankAccounts::route('/'),
            'create' => Pages\CreateBankAccount::route('/create'),
            'edit' => Pages\EditBankAccount::route('/{record}/edit'),
        ];
    }
}
