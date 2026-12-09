<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController
{
    public function index(Request $request)
    {
        $query = Article::query()->published()->with(['category', 'author']);
        $this->filter($query, $request);
        return ArticleResource::collection($query->latest('published_at')->paginate($request->integer('per_page', 12))->withQueryString());
    }

    public function show(Article $article): ArticleResource
    {
        abort_unless($article->status === 'published' && $article->published_at?->isPast(), 404);
        return new ArticleResource($article->load(['category', 'author', 'tags']));
    }

    private function filter($query, Request $request): void
    {
        if ($request->filled('search')) $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->string('search').'%')->orWhere('excerpt', 'like', '%'.$request->string('search').'%'));
        if ($request->filled('category')) $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')));
    }
}
