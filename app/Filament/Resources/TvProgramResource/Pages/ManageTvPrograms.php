<?php

namespace App\Filament\Resources\TvProgramResource\Pages;

use App\Filament\Resources\TvProgramResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageTvPrograms extends ManageRecords
{
    protected static string $resource = TvProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Tambah Program TV')];
    }
}
