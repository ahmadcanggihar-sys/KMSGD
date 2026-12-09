<?php

namespace App\Filament\Resources\Concerns;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

trait StoresMediaUpload
{
    protected function storeUploadedMedia(array $data, string $field = 'photo_upload', string $foreignKey = 'image_id'): array
    {
        $upload = $data[$field] ?? null;
        unset($data[$field]);

        if (is_array($upload)) {
            $upload = reset($upload);
        }

        if (! is_string($upload) || $upload === '') {
            return $data;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($upload)) {
            return $data;
        }

        $mime = $disk->mimeType($upload) ?: 'application/octet-stream';

        $media = Media::query()->create([
            'uploaded_by' => auth()->id(),
            'disk' => 'public',
            'path' => $upload,
            'original_name' => basename($upload),
            'mime_type' => $mime,
            'size' => $disk->size($upload),
            'kind' => str_starts_with($mime, 'video/') ? 'video' : 'image',
            'alt_text' => $data['name'] ?? $data['title'] ?? null,
        ]);

        $data[$foreignKey] = $media->id;

        return $data;
    }
}
