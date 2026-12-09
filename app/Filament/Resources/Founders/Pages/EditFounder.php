<?php

namespace App\Filament\Resources\Founders\Pages;

use App\Filament\Resources\Concerns\StoresMediaUpload;
use App\Filament\Resources\Founders\FounderResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFounder extends EditRecord
{
    use StoresMediaUpload;

    protected static string $resource = FounderResource::class;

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
