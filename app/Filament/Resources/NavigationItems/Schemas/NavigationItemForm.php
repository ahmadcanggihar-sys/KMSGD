<?php

namespace App\Filament\Resources\NavigationItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NavigationItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('parent_id')
                ->label('Induk menu')
                ->relationship('parent', 'label')
                ->searchable()
                ->preload()
                ->nullable()
                ->placeholder('Menu utama'),
            TextInput::make('label')
                ->label('Label')
                ->required()
                ->maxLength(255),
            TextInput::make('url')
                ->label('URL atau path')
                ->helperText('Contoh: /artikel, /kegiatan, mailto:email@example.com, atau https://...')
                ->required()
                ->maxLength(255),
            Select::make('location')
                ->label('Lokasi')
                ->options([
                    'header' => 'Header',
                    'footer-organisasi' => 'Footer — Organisasi',
                    'footer-terhubung' => 'Footer — Terhubung',
                ])
                ->required()
                ->default('header'),
            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->required()
                ->default(0),
            Toggle::make('is_visible')
                ->label('Tampilkan')
                ->default(true),
        ]);
    }
}
