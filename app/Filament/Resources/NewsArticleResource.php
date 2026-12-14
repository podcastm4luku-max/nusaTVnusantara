<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsArticleResource\Pages;
use App\Models\NewsArticle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class NewsArticleResource extends Resource
{
    protected static ?string $model = NewsArticle::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Redaksi & Konten TV';

    protected static ?string $navigationLabel = 'Berita (Detik News)';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Konten Berita')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Berita')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state)))
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('category_id')
                        ->label('Kategori')
                        ->relationship('category', 'name')
                        ->required()
                        ->preload(),

                    Forms\Components\Select::make('tv_program_id')
                        ->label('Program TV Terkait')
                        ->relationship('tvProgram', 'name')
                        ->preload(),

                    Forms\Components\Select::make('author_id')
                        ->label('Reporter / Presenter')
                        ->relationship('author', 'name')
                        ->preload(),

                    Forms\Components\Textarea::make('excerpt')
                        ->label('Ringkasan (Lead)')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\RichEditor::make('content')
                        ->label('Isi Berita Lengkap')
                        ->required()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Media & Publikasi')
                ->columns(3)
                ->schema([
                    Forms\Components\FileUpload::make('featured_image')
                        ->label('Foto Utama Berita')
                        ->image()
                        ->directory('news')
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('image_caption')
                        ->label('Keterangan Foto'),

                    Forms\Components\ViewField::make('video_file')
                        ->label('Video Berita (Maks. 1 GB)')
                        ->view('filament.forms.chunked-video-upload')
                        ->helperText('Unggah video berita format MP4, WebM, MOV, atau MKV (maksimal 1 GB / 1024 MB). Dapat langsung diputar di halaman utama.')
                        ->columnSpan(2),

                    Forms\Components\TextInput::make('video_caption')
                        ->label('Keterangan Video'),

                    Forms\Components\Select::make('status')
                        ->options([
                            'published' => 'Tayang (Published)',
                            'draft' => 'Draf',
                        ])
                        ->default('published')
                        ->required(),

                    Forms\Components\DateTimePicker::make('published_at')
                        ->label('Waktu Tayang (WIT)')
                        ->default(now()),

                    Forms\Components\Group::make([
                        Forms\Components\Toggle::make('is_headline')->label('Headline Utama'),
                        Forms\Components\Toggle::make('is_breaking')->label('Tandai Breaking News'),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Berita')
                    ->searchable()
                    ->limit(55)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge(),
                Tables\Columns\IconColumn::make('is_headline')
                    ->label('Headline')
                    ->boolean(),
                Tables\Columns\IconColumn::make('has_video')
                    ->label('Video')
                    ->boolean()
                    ->trueIcon('heroicon-o-video-camera')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('info'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'published' ? 'success' : 'gray'),
                Tables\Columns\TextColumn::make('views')
                    ->label('Dibaca')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tayang')
                    ->dateTime('d M Y H:i', 'Asia/Jayapura')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->options(['published' => 'Published', 'draft' => 'Draft']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsArticles::route('/'),
            'create' => Pages\CreateNewsArticle::route('/create'),
            'edit' => Pages\EditNewsArticle::route('/{record}/edit'),
        ];
    }
}
