<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\GalleryAlbumResource;
use App\Models\GalleryAlbum;

class GalleryController
{
    public function index()
    {
        return GalleryAlbumResource::collection(GalleryAlbum::query()->with('media')->latest()->paginate(12));
    }

    public function show(GalleryAlbum $galleryAlbum): GalleryAlbumResource
    {
        return new GalleryAlbumResource($galleryAlbum->load('media'));
    }
}
