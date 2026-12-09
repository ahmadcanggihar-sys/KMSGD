<?php

namespace App\Filament\Resources\Founders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FounderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('photo_upload')->label('Upload foto pendiri')->image()->disk('public')->directory('founders')->maxSize(51200)->columnSpanFull(),
                Select::make('image_id')->label('Atau pilih media yang sudah ada')->relationship('image', 'original_name')->searchable()->preload()->nullable(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('title'),
                Textarea::make('bio')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
