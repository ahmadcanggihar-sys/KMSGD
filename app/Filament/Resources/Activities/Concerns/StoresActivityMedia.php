<?php

namespace App\Filament\Resources\Activities\Concerns;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

trait StoresActivityMedia
{
    protected function storeActivityMedia(array $data): array
    {
        $upload = $data['featured_upload'] ?? null;
        unset($data['featured_upload']);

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
            'alt_text' => $data['title'] ?? null,
        ]);

        $data['featured_media_id'] = $media->id;

        return $data;
    }
}
