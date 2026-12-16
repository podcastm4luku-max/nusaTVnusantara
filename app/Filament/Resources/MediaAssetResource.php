<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaAssetResource\Pages;
use App\Models\MediaAsset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MediaAssetResource extends Resource
{
    protected static ?string $model = MediaAsset::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static ?string $navigationGroup = 'Control Room & Playout';

    protected static ?string $navigationLabel = 'Media Library (Playout)';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->label('Nama File / Judul Materi Siaran')
                ->required()
                ->columnSpanFull(),

            Forms\Components\Select::make('asset_type')
                ->label('Jenis Materi')
                ->options([
                    'program' => 'Program TV',
                    'news' => 'Berita (Detik News)',
                    'dialog' => 'Dialog / Talkshow',
                    'documentary' => 'Dokumenter',
                    'commercial' => 'Iklan (Commercial Break)',
                    'bumper' => 'Bumper / Station ID',
                    'filler' => 'Filler / Cadangan',
                ])
                ->required(),

            Forms\Components\Select::make('tv_program_id')
                ->label('Program Terkait')
                ->relationship('tvProgram', 'name')
                ->preload(),

            Forms\Components\TextInput::make('vps_path')
                ->label('Path File di VPS Auto Playout (Opsional)')
                ->placeholder('/opt/detik-ambon-playout/media/video.mp4')
                ->helperText('Otomatis terisi jika dikosongkan. Unggah file video di bawah agar bisa langsung diputar di Player Website.')
                ->columnSpanFull(),

            Forms\Components\ViewField::make('file_path')
                ->label('Upload File Video / Audio Siaran (MP4 / WebM / MOV / MP3, Maks. 1 GB)')
                ->view('filament.forms.chunked-video-upload')
                ->viewData([
                    'directory' => 'playout-media',
                    'uploadPrompt' => 'Seret & Lepas video atau audio MP3 siaran di sini atau',
                ])
                ->columnSpanFull(),

            Forms\Components\TextInput::make('duration_seconds')
                ->label('Durasi (detik)')
                ->numeric()
                ->default(3600)
                ->required(),

            Forms\Components\TextInput::make('resolution')
                ->label('Resolusi')
                ->default('1920x1080'),

            Forms\Components\TextInput::make('bitrate_kbps')
                ->label('Bitrate (kbps)')
                ->numeric()
                ->default(4000),

            Forms\Components\Select::make('status')
                ->options([
                    'ready' => 'Siap Tayang (Ready)',
                    'processing' => 'Encoding',
                    'archived' => 'Arsip',
                ])
                ->default('ready'),

            Forms\Components\Textarea::make('notes')->label('Catatan Teknis')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul Materi')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('asset_type')->label('Jenis')->badge(),
                Tables\Columns\TextColumn::make('vps_path')->label('Path VPS')->fontFamily('mono')->limit(38),
                Tables\Columns\IconColumn::make('has_playable_video')
                    ->label('Video')
                    ->boolean()
                    ->trueIcon('heroicon-o-video-camera')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('success'),
                Tables\Columns\TextColumn::make('duration_formatted')->label('Durasi'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'ready' ? 'success' : 'warning'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMediaAssets::route('/'),
        ];
    }
}
