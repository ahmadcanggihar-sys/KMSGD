<?php

namespace App\Filament\Resources\LeadershipPeriods\Pages;

use App\Filament\Resources\LeadershipPeriods\LeadershipPeriodResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditLeadershipPeriod extends EditRecord
{
    protected static string $resource = LeadershipPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
