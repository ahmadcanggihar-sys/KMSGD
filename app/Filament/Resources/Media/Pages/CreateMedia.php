<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $disk = $data['disk'] ?? 'public';
        $path = $data['path'] ?? null;

        if ($path && Storage::disk($disk)->exists($path)) {
            $mimeType = Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';
            $data['mime_type'] = $mimeType;
            $data['size'] = Storage::disk($disk)->size($path);
            $data['uploaded_by'] = auth()->id();
            $data['kind'] ??= str_starts_with($mimeType, 'image/') ? 'image' : (str_starts_with($mimeType, 'video/') ? 'video' : (str_starts_with($mimeType, 'audio/') ? 'audio' : 'document'));
        }

        $data['disk'] ??= 'public';
        return $data;
    }
}
