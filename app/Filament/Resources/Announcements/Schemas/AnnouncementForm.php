<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->nullable(),
            Select::make('featured_media_id')->relationship('featuredMedia', 'original_name')->searchable()->preload()->nullable(),
            Textarea::make('excerpt')->rows(3)->columnSpanFull(),
            RichEditor::make('content')->required()->columnSpanFull(),
            Select::make('priority')->options(['normal' => 'Normal', 'important' => 'Important', 'urgent' => 'Urgent'])->required()->default('normal'),
            Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->required()->default('draft'),
            DateTimePicker::make('published_at'),
            DateTimePicker::make('expires_at'),
            Toggle::make('is_featured')->default(false),
        ]);
    }
}
