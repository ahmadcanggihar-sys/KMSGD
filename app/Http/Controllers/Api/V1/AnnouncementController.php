<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController
{
    public function index(Request $request)
    {
        $query = Announcement::query()->published()->with('category');
        if ($request->filled('search')) $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->string('search').'%')->orWhere('excerpt', 'like', '%'.$request->string('search').'%'));
        return AnnouncementResource::collection($query->latest('published_at')->paginate($request->integer('per_page', 12))->withQueryString());
    }

    public function show(Announcement $announcement): AnnouncementResource
    {
        abort_unless($announcement->status === 'published' && $announcement->published_at?->isPast() && (!$announcement->expires_at || $announcement->expires_at->isFuture()), 404);
        return new AnnouncementResource($announcement->load('category'));
    }
}
