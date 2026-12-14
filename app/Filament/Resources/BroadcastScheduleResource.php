<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BroadcastScheduleResource\Pages;
use App\Models\BroadcastSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BroadcastScheduleResource extends Resource
{
    protected static ?string $model = BroadcastSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Control Room & Playout';

    protected static ?string $navigationLabel = 'Jadwal Siaran 24 Jam (WIT)';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('program_name')
                ->label('Nama Program Siaran')
                ->required(),

            Forms\Components\Select::make('tv_program_id')
                ->label('Relasi Program TV')
                ->relationship('tvProgram', 'name')
                ->preload(),

            Forms\Components\Select::make('day_of_week')
                ->label('Hari Tayang')
                ->options(BroadcastSchedule::dayLabels())
                ->default('daily')
                ->required(),

            Forms\Components\TimePicker::make('start_time')
                ->label('Jam Mulai (WIT)')
                ->seconds(false)
                ->required(),

            Forms\Components\TimePicker::make('end_time')
                ->label('Jam Selesai (WIT)')
                ->seconds(false)
                ->required(),

            Forms\Components\TextInput::make('episode_title')
                ->label('Judul Episode / Topik Khusus'),

            Forms\Components\Textarea::make('notes')
                ->label('Keterangan Program')
                ->columnSpanFull(),

            Forms\Components\Toggle::make('is_special')->label('Program Khusus Hari Tertentu'),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_time')
            ->columns([
                Tables\Columns\TextColumn::make('day_of_week')
                    ->label('Hari')
                    ->formatStateUsing(fn (string $state) => BroadcastSchedule::dayLabels()[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => $state === 'daily' ? 'info' : 'warning'),
                Tables\Columns\TextColumn::make('start_time')->label('Mulai WIT')->sortable(),
                Tables\Columns\TextColumn::make('end_time')->label('Selesai WIT'),
                Tables\Columns\TextColumn::make('program_name')->label('Program Siaran')->weight('bold')->searchable(),
                Tables\Columns\IconColumn::make('is_special')->label('Khusus')->boolean(),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('day_of_week')
                    ->label('Hari')
                    ->options(BroadcastSchedule::dayLabels()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBroadcastSchedules::route('/'),
        ];
    }
}
