<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->nullable(),
            Select::make('author_id')->relationship('author', 'name')->searchable()->preload()->nullable(),
            Select::make('featured_media_id')->relationship('featuredMedia', 'original_name')->searchable()->preload()->nullable(),
            Select::make('social_image_id')->relationship('socialImage', 'original_name')->searchable()->preload()->nullable(),
            Select::make('tags')->relationship('tags', 'name')->multiple()->preload()->searchable()->columnSpanFull(),
            Textarea::make('excerpt')->rows(3)->columnSpanFull(),
            RichEditor::make('content')->required()->columnSpanFull(),
            Select::make('status')->options(['draft' => 'Draft', 'scheduled' => 'Scheduled', 'published' => 'Published'])->required()->default('draft'),
            DateTimePicker::make('published_at'),
            TextInput::make('seo_title')->maxLength(255),
            Textarea::make('meta_description')->rows(3)->maxLength(500)->columnSpanFull(),
        ]);
    }
}
