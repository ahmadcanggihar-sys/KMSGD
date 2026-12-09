<?php

namespace App\Filament\Resources\FormerLeaderships\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FormerLeadershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            Select::make('period_id')->relationship('period', 'name')->searchable()->preload()->nullable(),
            Select::make('position_id')->relationship('position', 'title')->searchable()->preload()->nullable(),
            Select::make('image_id')->relationship('image', 'original_name')->searchable()->preload()->nullable(),
            Textarea::make('bio')->rows(5)->columnSpanFull(),
            TextInput::make('sort_order')->numeric()->default(0),
        ]);
    }
}
