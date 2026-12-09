<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'author_id', 'featured_media_id', 'social_image_id', 'title', 'slug', 'excerpt', 'content', 'status', 'published_at', 'seo_title', 'meta_description'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function author() { return $this->belongsTo(User::class, 'author_id'); }
    public function featuredMedia() { return $this->belongsTo(Media::class, 'featured_media_id'); }
    public function socialImage() { return $this->belongsTo(Media::class, 'social_image_id'); }
    public function tags() { return $this->belongsToMany(Tag::class); }
}
