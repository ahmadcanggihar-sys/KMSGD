<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt, 'content' => $this->when($request->routeIs('api.v1.activities.show'), $this->content), 'starts_at' => $this->starts_at, 'ends_at' => $this->ends_at, 'location' => $this->location, 'registration_url' => $this->registration_url, 'category' => $this->whenLoaded('category')];
    }
}
