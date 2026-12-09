<?php

namespace App\Filament\Resources\SpecialBodies\Pages;

use App\Filament\Resources\SpecialBodies\SpecialBodyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSpecialBody extends EditRecord
{
    protected static string $resource = SpecialBodyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
