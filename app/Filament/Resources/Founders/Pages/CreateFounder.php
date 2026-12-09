<?php

namespace App\Filament\Resources\Founders\Pages;

use App\Filament\Resources\Concerns\StoresMediaUpload;
use App\Filament\Resources\Founders\FounderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFounder extends CreateRecord
{
    use StoresMediaUpload;

    protected static string $resource = FounderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->storeUploadedMedia($data);
    }
}
