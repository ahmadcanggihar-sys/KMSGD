<?php

namespace App\Filament\Resources\FooterLinks\Pages;

use App\Filament\Resources\FooterLinks\FooterLinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFooterLink extends EditRecord
{
    protected static string $resource = FooterLinkResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['location'] = 'footer-organisasi';

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Hapus'),
        ];
    }
}
