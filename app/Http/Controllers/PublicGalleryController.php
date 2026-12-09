<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PublicGalleryController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Public/Gallery', [
            'albums' => GalleryAlbum::query()->with(['media' => fn ($query) => $query->where('kind', 'image')->latest()])->latest()->get()->map(fn (GalleryAlbum $album): array => [
                'title' => $album->title,
                'description' => $album->description,
                'media' => $album->media->map(fn ($media): array => ['url' => Storage::disk($media->disk)->url($media->path), 'alt' => $media->alt_text ?: $media->original_name, 'caption' => $media->caption])->values(),
            ])->values(),
        ]);
    }
}
