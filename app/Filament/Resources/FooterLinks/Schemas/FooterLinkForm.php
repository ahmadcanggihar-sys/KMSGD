<?php

namespace App\Filament\Resources\FooterLinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FooterLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')
                ->label('Label')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('URL / Halaman')
                ->required()
                ->maxLength(255)
                ->helperText('Contoh: /sejarah, /visi-misi, atau https://...'),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0),
            Toggle::make('is_visible')
                ->label('Tampilkan')
                ->default(true),
        ]);
    }
}
