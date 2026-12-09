<?php

namespace App\Filament\Resources\FooterLinks\Pages;

use App\Filament\Resources\FooterLinks\FooterLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFooterLink extends CreateRecord
{
    protected static string $resource = FooterLinkResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['location'] = 'footer-organisasi';
        $data['parent_id'] = null;

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
