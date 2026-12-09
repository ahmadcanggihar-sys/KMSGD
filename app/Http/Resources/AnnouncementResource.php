<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnnouncementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt, 'content' => $this->when($request->routeIs('api.v1.announcements.show'), $this->content), 'priority' => $this->priority, 'published_at' => $this->published_at, 'expires_at' => $this->expires_at, 'category' => $this->whenLoaded('category')];
    }
}
