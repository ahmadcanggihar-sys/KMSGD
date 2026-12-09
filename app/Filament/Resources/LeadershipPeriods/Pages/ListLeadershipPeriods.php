<?php

namespace App\Filament\Resources\LeadershipPeriods\Pages;

use App\Filament\Resources\LeadershipPeriods\LeadershipPeriodResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLeadershipPeriods extends ListRecords
{
    protected static string $resource = LeadershipPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
