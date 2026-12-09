<?php

namespace App\Filament\Resources\LeadershipMembers\Pages;

use App\Filament\Resources\Concerns\StoresMediaUpload;
use App\Filament\Resources\LeadershipMembers\LeadershipMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditLeadershipMember extends EditRecord
{
    use StoresMediaUpload;

    protected static string $resource = LeadershipMemberResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->storeUploadedMedia($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
