<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BroadcastLogResource\Pages;
use App\Models\BroadcastLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BroadcastLogResource extends Resource
{
    protected static ?string $model = BroadcastLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Control Room & Playout';

    protected static ?string $navigationLabel = 'Log & Riwayat Siaran';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('event_type')->required(),
            Forms\Components\TextInput::make('program_name'),
            Forms\Components\TextInput::make('mode')->default('AUTO'),
            Forms\Components\TextInput::make('status')->default('OK'),
            Forms\Components\TextInput::make('operator_name')->default('Operator Studio'),
            Forms\Components\Textarea::make('message')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('logged_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('logged_at')->label('Waktu WIT')->dateTime('d M Y H:i:s', 'Asia/Jayapura')->sortable(),
                Tables\Columns\TextColumn::make('event_type')->label('Tipe')->badge(),
                Tables\Columns\TextColumn::make('program_name')->label('Program')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('mode')->label('Mode')->badge(),
                Tables\Columns\TextColumn::make('operator_name')->label('Operator'),
                Tables\Columns\TextColumn::make('message')->label('Detail')->wrap()->searchable(),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBroadcastLogs::route('/'),
        ];
    }
}
