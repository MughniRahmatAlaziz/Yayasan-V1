<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Donation;
use App\Models\Program;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Exports\DonationsExport;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\DonationResource\Pages;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pemberi Donasi';
    protected static ?string $pluralModelLabel = 'Donasi';
    protected static ?string $modelLabel = 'Donasi';
    protected static ?string $navigationGroup = 'Donasi';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('invoice_number')
                    ->label('Nomor Invoice')
                    ->disabled(),

                Forms\Components\TextInput::make('program.title')
                    ->label('Program Donasi')
                    ->disabled(),

                Forms\Components\TextInput::make('donator_name')
                    ->label('Nama Donatur')
                    ->disabled(),

                Forms\Components\TextInput::make('donator_email')
                    ->label('Email Donatur')
                    ->disabled(),

                Forms\Components\TextInput::make('amount')
                    ->label('Jumlah Donasi')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),

                Forms\Components\Textarea::make('note')
                    ->label('Catatan / Doa Donatur')
                    ->disabled()
                    ->columnSpanFull(),

                Forms\Components\Select::make('status')
                    ->label('Status Donasi')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed'  => 'Failed',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('Invoice')
                    ->searchable(),

                Tables\Columns\TextColumn::make('program.title')
                    ->label('Program Donasi')
                    ->searchable(),

                Tables\Columns\TextColumn::make('donator_name')
                    ->label('Nama Donatur')
                    ->formatStateUsing(fn($record) => $record->is_anonymous ? 'Hamba Allah' : $record->donator_name)
                    ->icon(fn($record) => $record->is_anonymous ? 'heroicon-o-lock-closed' : '')
                    ->color(fn($record) => $record->is_anonymous ? 'gray' : null)
                    ->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah Donasi')
                    ->sortable()
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'success',
                        'danger'  => 'failed',
                    ])
                    ->icons([
                        'heroicon-o-clock'         => 'pending',
                        'heroicon-o-check-circle'  => 'success',
                        'heroicon-o-x-circle'      => 'failed',
                    ])
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('program')
                    ->label('Filter Program')
                    ->relationship('program', 'title') // Ambil data dari relasi 'program'
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed'  => 'Failed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new DonationsExport(), 'laporan-donasi.xlsx');
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
            'edit'  => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}
