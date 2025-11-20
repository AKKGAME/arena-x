<?php

namespace App\Filament\Resources\PubgMatchResource\Pages;

use App\Filament\Resources\PubgMatchResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPubgMatches extends ListRecords
{
    protected static string $resource = PubgMatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
