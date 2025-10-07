<?php

namespace App\Filament\Resources;

use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Filament\Resources\ProgramResource\Pages;
use App\Filament\Resources\ProgramResource\RelationManagers;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Donasi';
    protected static ?string $navigationLabel = 'Program Donasi';
    protected static ?string $slug = 'programs';

    // ------------------------------------------------------------
    // FORM SECTION
    // ------------------------------------------------------------
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Program')
                ->schema([
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->label('Kategori Program')
                        ->required(),

                    Forms\Components\TextInput::make('title')
                        ->label('Judul Program')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(
                            fn(Set $set, ?string $state) =>
                            $set('slug', Str::slug($state))
                        ),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Target & Donasi')
                ->schema([
                    Forms\Components\TextInput::make('target_amount')
                        ->label('Target Donasi')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),

                    Forms\Components\TextInput::make('fixed_amount')
                        ->label('Nominal Donasi Tetap (Opsional)')
                        ->numeric()
                        ->prefix('Rp')
                        ->helperText('Kosongkan jika donatur boleh mengisi nominal bebas.'),
                ]),

            Forms\Components\Section::make('Pengaturan Program')
                ->schema([
                    Forms\Components\FileUpload::make('thumbnail')
                        ->label('Gambar Program')
                        ->image()
                        ->directory('program-thumbnails')
                        ->maxSize(2048),

                    Forms\Components\DatePicker::make('end_date')
                        ->label('Tanggal Berakhir')
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'active' => 'Aktif',
                            'finished' => 'Selesai',
                            'closed' => 'Ditutup',
                        ])
                        ->required(),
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
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Program')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),

                Tables\Columns\TextColumn::make('target_amount')
                    ->label('Target Donasi')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('collected_amount')
                    ->label('Terkumpul')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Berakhir')
                    ->date()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'finished',
                        'danger'  => 'closed',
                    ])
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Program')
                    ->options([
                        'active' => 'Aktif',
                        'finished' => 'Selesai',
                        'closed' => 'Ditutup',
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
            ]);
    }

    // ------------------------------------------------------------
    // RELATION SECTION
    // ------------------------------------------------------------
    public static function getRelations(): array
    {
        return [
            RelationManagers\UpdatesRelationManager::class,
            RelationManagers\DonationItemsRelationManager::class,
        ];
    }

    // ------------------------------------------------------------
    // PAGE SECTION
    // ------------------------------------------------------------
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}
