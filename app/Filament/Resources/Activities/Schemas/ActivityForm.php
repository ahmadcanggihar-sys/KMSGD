<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
            Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->nullable(),
            Select::make('featured_media_id')->label('Atau pilih media yang sudah ada')->relationship('featuredMedia', 'original_name')->searchable()->preload()->nullable(),
            FileUpload::make('featured_upload')->label('Upload foto / video kegiatan')->helperText('File akan otomatis masuk ke Media. Kosongkan jika memilih media yang sudah ada.')->disk('public')->directory('activities')->acceptedFileTypes(['image/*', 'video/*'])->maxSize(102400)->columnSpanFull(),
            Textarea::make('excerpt')->rows(3)->columnSpanFull(),
            RichEditor::make('content')->required()->columnSpanFull(),
            DateTimePicker::make('starts_at')->required(),
            DateTimePicker::make('ends_at'),
            TextInput::make('location')->maxLength(255),
            TextInput::make('registration_url')->url()->maxLength(255),
            Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->required()->default('draft'),
            Toggle::make('is_featured')->default(false),
        ]);
    }
}
