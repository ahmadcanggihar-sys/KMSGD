<?php

namespace App\Filament\Resources\FormerLeaderships\Pages;

use App\Filament\Resources\FormerLeaderships\FormerLeadershipResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFormerLeadership extends EditRecord
{
    protected static string $resource = FormerLeadershipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
