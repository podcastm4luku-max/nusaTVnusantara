<?php

namespace App\Filament\Resources\RedaksiContactResource\Pages;

use App\Filament\Resources\RedaksiContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageRedaksiContacts extends ManageRecords
{
    protected static string $resource = RedaksiContactResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Tambah Info Kontak Redaksi')];
    }
}
