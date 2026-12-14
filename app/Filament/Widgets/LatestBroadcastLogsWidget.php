<?php

namespace App\Filament\Widgets;

use App\Models\BroadcastLog;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBroadcastLogsWidget extends BaseWidget
{
    protected static ?string $heading = 'Log Siaran Auto Playout & Studio Terbaru (WIT)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(BroadcastLog::query()->latest('logged_at')->limit(8))
            ->columns([
                Tables\Columns\TextColumn::make('logged_at')
                    ->label('Waktu (WIT)')
                    ->dateTime('d M Y H:i:s', 'Asia/Jayapura')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('event_type')
                    ->label('Event')
                    ->colors([
                        'success' => ['playout_start', 'auto_next', 'vps_heartbeat'],
                        'warning' => ['commercial_break', 'breaking_insert'],
                        'danger' => ['emergency_live'],
                        'info' => ['program_change', 'manual_override'],
                    ]),
                Tables\Columns\TextColumn::make('program_name')
                    ->label('Program')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('mode')
                    ->label('Mode')
                    ->badge(),
                Tables\Columns\TextColumn::make('message')
                    ->label('Keterangan')
                    ->wrap(),
            ])
            ->paginated(false);
    }
}
