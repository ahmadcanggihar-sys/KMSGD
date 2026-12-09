<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('email')->email()->required()->maxLength(190),
            TextInput::make('subject')->required()->maxLength(190),
            Textarea::make('message')->required()->rows(8)->columnSpanFull(),
            Select::make('status')->options(['unread' => 'Belum dibaca', 'read' => 'Dibaca', 'replied' => 'Dibalas'])->required()->default('unread'),
            Select::make('handled_by')->relationship('handler', 'name')->searchable()->preload()->nullable(),
            TextInput::make('ip_address')->disabled()->dehydrated(false),
            Textarea::make('user_agent')->disabled()->dehydrated(false)->columnSpanFull(),
        ]);
    }
}
