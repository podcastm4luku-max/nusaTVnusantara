<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BreakingNewsResource\Pages;
use App\Models\BreakingNews;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BreakingNewsResource extends Resource
{
    protected static ?string $model = BreakingNews::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Redaksi & Konten TV';

    protected static ?string $navigationLabel = 'Breaking News & Ticker';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('label')
                ->label('Badge Label')
                ->options([
                    'BREAKING NEWS' => 'BREAKING NEWS',
                    'LIVE ON AIR' => 'LIVE ON AIR',
                    'DIALOG PUBLIK' => 'DIALOG PUBLIK',
                    'INFO MALUKU' => 'INFO MALUKU',
                    'CERITA MALUKU' => 'CERITA MALUKU',
                    'SPORT MALUKU' => 'SPORT MALUKU',
                ])
                ->default('BREAKING NEWS')
                ->required(),

            Forms\Components\TextInput::make('priority')
                ->label('Prioritas (Makin besar di depan)')
                ->numeric()
                ->default(50),

            Forms\Components\Textarea::make('content')
                ->label('Teks Running Text / Pengumuman')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Forms\Components\TextInput::make('link_url')
                ->label('Tautan (Opsional)')
                ->placeholder('/live atau /berita'),

            Forms\Components\DateTimePicker::make('expires_at')
                ->label('Berakhir Pada (Opsional)'),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktif Tayang di Ticker')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('priority', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('label')->badge()->color('danger'),
                Tables\Columns\TextColumn::make('content')->label('Teks Ticker')->limit(65)->searchable(),
                Tables\Columns\TextColumn::make('priority')->label('Prioritas')->sortable(),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBreakingNews::route('/'),
        ];
    }
}
