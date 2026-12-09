<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['album_id', 'uploaded_by', 'disk', 'path', 'original_name', 'mime_type', 'size', 'width', 'height', 'kind', 'alt_text', 'caption', 'credit'];

    protected $attributes = ['disk' => 'public', 'kind' => 'image'];

    protected static function booted(): void
    {
        static::creating(function (Media $media): void {
            $media->disk ??= 'public';

            if (is_string($media->path) && $media->path !== '' && Storage::disk($media->disk)->exists($media->path)) {
                $media->size ??= Storage::disk($media->disk)->size($media->path);
                $media->mime_type ??= Storage::disk($media->disk)->mimeType($media->path) ?: 'application/octet-stream';

                if (str_starts_with((string) $media->mime_type, 'image/')) {
                    $dimensions = @getimagesize(Storage::disk($media->disk)->path($media->path));
                    if ($dimensions !== false) {
                        $media->width ??= $dimensions[0];
                        $media->height ??= $dimensions[1];
                    }
                }
            }

            $media->size ??= 0;
            $media->mime_type ??= 'application/octet-stream';
        });
    }

    public function album()
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
