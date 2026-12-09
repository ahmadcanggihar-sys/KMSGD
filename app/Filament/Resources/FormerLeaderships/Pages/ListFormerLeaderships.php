<?php

namespace App\Filament\Resources\FormerLeaderships\Pages;

use App\Filament\Resources\FormerLeaderships\FormerLeadershipResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFormerLeaderships extends ListRecords
{
    protected static string $resource = FormerLeadershipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
