<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('key')->required()->unique(ignoreRecord: true)->maxLength(255),
            Select::make('type')->options(['string' => 'Text', 'integer' => 'Number', 'boolean' => 'Boolean', 'json' => 'JSON'])->required()->default('string'),
            Textarea::make('value')->rows(5)->columnSpanFull(),
            Toggle::make('is_public')->default(false),
        ]);
    }
}
