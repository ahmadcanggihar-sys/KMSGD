<?php

namespace App\Filament\Resources\OrganizationalPositions\Pages;

use App\Filament\Resources\OrganizationalPositions\OrganizationalPositionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationalPositions extends ListRecords
{
    protected static string $resource = OrganizationalPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
