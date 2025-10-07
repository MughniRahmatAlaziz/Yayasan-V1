<?php

namespace App\Filament\Resources;

use App\Models\Album;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Forms\Set;
use App\Filament\Resources\AlbumResource\Pages;
use App\Filament\Resources\AlbumResource\RelationManagers;

class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;

    // Ubah ikon jadi lebih relevan
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Galeri';
    protected static ?string $modelLabel = 'Album Foto';
    protected static ?string $pluralModelLabel = 'Album Foto';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Album')
                ->description('Isi detail album dengan lengkap agar pengelolaan galeri lebih mudah.')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Album')
                        ->placeholder('Contoh: Kegiatan Desa Agustus 2025')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                        ->helperText('Judul akan otomatis mengisi slug di bawah.'),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug (otomatis)')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->disabled()
                        ->dehydrated(true)
                        ->helperText('Slug digunakan untuk URL unik setiap album.'),

                    Forms\Components\RichEditor::make('description')
                        ->label('Deskripsi')
                        ->placeholder('Tuliskan deskripsi singkat tentang album ini...')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'bulletList',
                            'orderedList',
                            'link',
                        ])
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Album')
                    ->searchable()
                    ->sortable()
                    ->limit(40)
                    ->tooltip(fn($record) => $record->title),

                Tables\Columns\BadgeColumn::make('photos_count')
                    ->counts('photos')
                    ->label('Jumlah Foto')
                    ->colors([
                        'primary',
                        'success' => fn(int $state): bool => $state > 20,
                        'warning' => fn(int $state): bool => $state > 0 && $state <= 5,
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->color('danger')
                    ->label('Hapus Terpilih'),
            ])
            ->striped()
            ->emptyStateHeading('Belum ada album')
            ->emptyStateDescription('Buat album baru untuk mulai mengelola foto-foto.')
            ->emptyStateIcon('heroicon-o-photo');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAlbums::route('/'),
            'create' => Pages\CreateAlbum::route('/create'),
            'edit' => Pages\EditAlbum::route('/{record}/edit'),
        ];
    }
}
