<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VideoResource\Pages;
use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class VideoResource extends Resource
{
    protected static ?string $model = Video::class;

    protected static ?string $navigationIcon = 'heroicon-o-play-circle';

    protected static ?string $navigationGroup = 'Redaksi & Konten TV';

    protected static ?string $navigationLabel = 'Video Tayangan Ulang (VOD)';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul Video')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state)))
                ->columnSpanFull(),

            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),

            Forms\Components\Select::make('tv_program_id')
                ->label('Program TV')
                ->relationship('tvProgram', 'name')
                ->preload(),

            Forms\Components\Select::make('category_id')
                ->label('Kategori')
                ->relationship('category', 'name')
                ->preload(),

            Forms\Components\TextInput::make('duration_label')
                ->label('Durasi')
                ->placeholder('45:00')
                ->default('30:00'),

            Forms\Components\TextInput::make('video_url')
                ->label('URL Embed / Streaming / YouTube')
                ->placeholder('https://live.detikambon.com/ atau URL YouTube')
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('video_file')
                ->label('Atau Upload File Video (MP4)')
                ->acceptedFileTypes(['video/mp4', 'video/webm'])
                ->directory('videos')
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('thumbnail')
                ->label('Thumbnail Video')
                ->image()
                ->directory('video-thumbnails')
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Tayangan')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Select::make('status')
                ->options(['published' => 'Tayang', 'draft' => 'Draf'])
                ->default('published'),

            Forms\Components\DateTimePicker::make('published_at')
                ->label('Tanggal Tayang')
                ->default(now()),

            Forms\Components\Toggle::make('is_featured')->label('Tampilkan di Unggulan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul Video')->searchable()->limit(50)->weight('bold'),
                Tables\Columns\TextColumn::make('tvProgram.name')->label('Program')->badge(),
                Tables\Columns\TextColumn::make('duration_label')->label('Durasi'),
                Tables\Columns\TextColumn::make('views')->label('Ditonton')->numeric(),
                Tables\Columns\IconColumn::make('is_featured')->label('Unggulan')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageVideos::route('/'),
        ];
    }
}
