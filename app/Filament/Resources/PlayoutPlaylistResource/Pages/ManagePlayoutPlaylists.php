<?php

namespace App\Filament\Resources\PlayoutPlaylistResource\Pages;

use App\Filament\Resources\PlayoutPlaylistResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePlayoutPlaylists extends ManageRecords
{
    protected static string $resource = PlayoutPlaylistResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Buat Playlist Baru')->modalWidth('5xl')];
    }
}
