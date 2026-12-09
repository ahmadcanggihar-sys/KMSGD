<?php

namespace App\Filament\Resources\OrganizationalPositions\Pages;

use App\Filament\Resources\OrganizationalPositions\OrganizationalPositionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganizationalPosition extends EditRecord
{
    protected static string $resource = OrganizationalPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
