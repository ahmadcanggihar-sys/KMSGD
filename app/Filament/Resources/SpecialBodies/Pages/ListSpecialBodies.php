<?php

namespace App\Filament\Resources\SpecialBodies\Pages;

use App\Filament\Resources\SpecialBodies\SpecialBodyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpecialBodies extends ListRecords
{
    protected static string $resource = SpecialBodyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
