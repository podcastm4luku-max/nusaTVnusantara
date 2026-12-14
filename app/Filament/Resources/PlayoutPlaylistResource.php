<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlayoutPlaylistResource\Pages;
use App\Models\PlayoutPlaylist;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlayoutPlaylistResource extends Resource
{
    protected static ?string $model = PlayoutPlaylist::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationGroup = 'Control Room & Playout';

    protected static ?string $navigationLabel = 'Playlist & Rundown';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Playlist / Rundown')
                ->required()
                ->columnSpanFull(),

            Forms\Components\DatePicker::make('broadcast_date')
                ->label('Tanggal Siaran (WIT)')
                ->default(now())
                ->required(),

            Forms\Components\Select::make('mode')
                ->label('Mode Playout')
                ->options(['auto' => 'AUTO', 'manual' => 'MANUAL'])
                ->default('auto'),

            Forms\Components\Select::make('status')
                ->options([
                    'scheduled' => 'Terjadwal',
                    'playing' => 'Sedang Berjalan (PLAY)',
                    'paused' => 'Dijeda (PAUSED)',
                    'completed' => 'Selesai',
                ])
                ->default('scheduled'),

            Forms\Components\Group::make([
                Forms\Components\Toggle::make('is_loop')->label('Loop Playlist 24 Jam')->default(true),
                Forms\Components\Toggle::make('is_active')->label('Playlist Aktif')->default(true),
            ]),

            Forms\Components\Textarea::make('notes')->label('Catatan Rundown')->columnSpanFull(),

            Forms\Components\Repeater::make('items')
                ->label('Urutan Video / Acara dalam Playlist')
                ->relationship()
                ->orderColumn('sort_order')
                ->collapsible()
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Acara / Segmen')
                        ->required(),
                    Forms\Components\Select::make('media_asset_id')
                        ->label('File Media VPS')
                        ->relationship('mediaAsset', 'title')
                        ->preload(),
                    Forms\Components\Select::make('item_type')
                        ->label('Jenis')
                        ->options([
                            'program' => 'Program',
                            'commercial' => 'Commercial Break',
                            'bumper' => 'Bumper',
                            'breaking' => 'Breaking News',
                            'live' => 'Live Studio',
                        ])
                        ->default('program'),
                    Forms\Components\TimePicker::make('scheduled_start')
                        ->label('Jam Mulai WIT')
                        ->required(),
                    Forms\Components\TimePicker::make('scheduled_end')
                        ->label('Jam Selesai WIT'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'waiting' => 'MENUNGGU',
                            'next' => 'BERIKUTNYA',
                            'playing' => 'SEDANG TAYANG',
                            'completed' => 'SELESAI',
                            'skipped' => 'DILEWATI',
                        ])
                        ->default('waiting'),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('broadcast_date', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Rundown')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('broadcast_date')->label('Tanggal')->date('d M Y'),
                Tables\Columns\TextColumn::make('items_count')->label('Jumlah Slot')->counts('items'),
                Tables\Columns\TextColumn::make('mode')->badge(),
                Tables\Columns\IconColumn::make('is_loop')->label('Loop')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePlayoutPlaylists::route('/'),
        ];
    }
}
