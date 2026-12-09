<?php

namespace App\Filament\Resources\LeadershipMembers\Pages;

use App\Filament\Resources\Concerns\StoresMediaUpload;
use App\Filament\Resources\LeadershipMembers\LeadershipMemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLeadershipMember extends CreateRecord
{
    use StoresMediaUpload;

    protected static string $resource = LeadershipMemberResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->storeUploadedMedia($data);
    }
}
