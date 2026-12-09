<?php

namespace App\Filament\Resources\Media\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('album_id')->relationship('album', 'title')->searchable()->preload()->nullable(),
            FileUpload::make('path')->disk('public')->directory('media')->storeFileNamesIn('original_name')->acceptedFileTypes(['image/*', 'video/*', 'audio/*', 'application/pdf'])->maxSize(51200)->required(),
            Select::make('kind')->options(['image' => 'Gambar', 'video' => 'Video', 'audio' => 'Audio', 'document' => 'Dokumen'])->required()->default('image'),
            TextInput::make('alt_text')->maxLength(255),
            Textarea::make('caption')->rows(3)->columnSpanFull(),
            TextInput::make('credit')->maxLength(255),
            TextInput::make('mime_type')->disabled()->dehydrated(false),
            TextInput::make('size')->disabled()->dehydrated(false),
        ]);
    }
}
