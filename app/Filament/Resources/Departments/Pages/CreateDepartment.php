<?php

namespace App\Filament\Resources\Departments\Pages;

use App\Filament\Resources\Concerns\StoresMediaUpload;
use App\Filament\Resources\Departments\DepartmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDepartment extends CreateRecord
{
    use StoresMediaUpload;

    protected static string $resource = DepartmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->storeUploadedMedia($data);
    }
}
