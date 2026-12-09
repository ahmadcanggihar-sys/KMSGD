<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'slug' => $this->slug, 'excerpt' => $this->excerpt, 'content' => $this->when($request->routeIs('api.v1.articles.show'), $this->content), 'status' => $this->status, 'published_at' => $this->published_at, 'category' => $this->whenLoaded('category'), 'author' => $this->whenLoaded('author', fn () => ['id' => $this->author->id, 'name' => $this->author->name]), 'created_at' => $this->created_at];
    }
}
