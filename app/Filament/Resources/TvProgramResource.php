<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TvProgramResource\Pages;
use App\Models\TvProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TvProgramResource extends Resource
{
    protected static ?string $model = TvProgram::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';

    protected static ?string $navigationGroup = 'Redaksi & Konten TV';

    protected static ?string $navigationLabel = 'Program Acara TV';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Program TV')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('tagline')
                ->label('Tagline Singkat')
                ->columnSpanFull(),

            Forms\Components\Select::make('category')
                ->label('Jenis Program')
                ->options([
                    'Berita' => 'Berita',
                    'Dialog' => 'Dialog',
                    'Talkshow' => 'Talkshow',
                    'Dokumenter' => 'Dokumenter',
                    'Olahraga' => 'Olahraga',
                    'Ekonomi' => 'Ekonomi',
                    'Hiburan' => 'Hiburan',
                    'Produksi' => 'Produksi',
                ])
                ->required(),

            Forms\Components\TextInput::make('schedule_label')
                ->label('Label Jam Tayang')
                ->placeholder('06.00 • 12.00 • 18.00 WIT'),

            Forms\Components\Select::make('host_id')
                ->label('Presenter / Host Utama')
                ->relationship('host', 'name')
                ->preload(),

            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan Tampil')
                ->numeric()
                ->default(0),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi Program')
                ->rows(4)
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('thumbnail')
                ->label('Poster / Banner Program')
                ->image()
                ->directory('programs')
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_featured')->label('Program Unggulan')->default(true),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Program')->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge(),
                Tables\Columns\TextColumn::make('schedule_label')->label('Jam Tayang WIT'),
                Tables\Columns\TextColumn::make('host.name')->label('Presenter'),
                Tables\Columns\IconColumn::make('is_featured')->label('Unggulan')->boolean(),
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
            'index' => Pages\ManageTvPrograms::route('/'),
        ];
    }
}
