<?php

namespace App\Filament\Resources\BroadcastScheduleResource\Pages;

use App\Filament\Resources\BroadcastScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageBroadcastSchedules extends ManageRecords
{
    protected static string $resource = BroadcastScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Tambah Slot Jadwal')];
    }
}
