<?php

namespace App\Filament\Resources;

use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Filament\Resources\PostResource\Pages;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Artikel';
    protected static ?string $pluralModelLabel = 'Artikel';
    protected static ?string $modelLabel = 'Artikel';
    protected static ?string $navigationGroup = 'Konten Website';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(3)
            ->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->description('Masukkan judul dan URL untuk artikel ini.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Artikel')
                            ->placeholder('Masukkan judul artikel')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->prefix('https://domain.com/blog/')
                            ->placeholder('judul-artikel')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ])
                    ->columnSpan(2),

                Forms\Components\Section::make('Pengaturan Publikasi')
                    ->description('Atur status dan waktu publikasi artikel.')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publikasikan Sekarang?')
                            ->inline(false),

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now())
                            ->helperText('Biarkan kosong untuk menyimpan sebagai draft.'),
                    ])
                    ->columnSpan(1),

                Forms\Components\Section::make('Gambar Unggulan')
                    ->description('Upload gambar utama untuk artikel ini.')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->directory('posts')
                            ->imageEditor()
                            ->imagePreviewHeight('150')
                            ->hint('Format disarankan: JPG atau PNG'),
                    ])
                    ->columnSpanFull(),

                Forms\Components\Section::make('Konten Artikel')
                    ->description('Tulis isi artikel di bawah ini.')
                    ->schema([
                        Forms\Components\RichEditor::make('content')
                            ->label('Isi Artikel')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'strike',
                                'link',
                                'orderedList',
                                'bulletList',
                                'blockquote',
                                'codeBlock',
                                'h2',
                                'h3',
                                'hr',
                                'undo',
                                'redo',
                            ])
                            ->placeholder('Tulis isi artikel di sini...')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->square()
                    ->height(40)
                    ->width(40),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(fn($record) => $record->title),

                Tables\Columns\BadgeColumn::make('is_published')
                    ->label('Status')
                    ->colors([
                        'success' => fn($state) => $state === true,
                        'gray' => fn($state) => $state === false,
                    ])
                    ->formatStateUsing(fn($state) => $state ? 'Published' : 'Draft'),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->striped()
            ->filters([
                Tables\Filters\SelectFilter::make('is_published')
                    ->label('Status')
                    ->options([
                        true => 'Published',
                        false => 'Draft',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->tooltip('Lihat Artikel'),

                Tables\Actions\EditAction::make()
                    ->tooltip('Edit Artikel'),

                Tables\Actions\DeleteAction::make()
                    ->tooltip('Hapus Artikel'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
