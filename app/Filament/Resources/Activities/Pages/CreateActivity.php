<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Activities\Concerns\StoresActivityMedia;
use Filament\Resources\Pages\CreateRecord;

class CreateActivity extends CreateRecord
{
    use StoresActivityMedia;

    protected static string $resource = ActivityResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->storeActivityMedia($data);
    }
}
