<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['category_id', 'featured_media_id', 'title', 'slug', 'excerpt', 'content', 'starts_at', 'ends_at', 'location', 'registration_url', 'status', 'is_featured'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_featured' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function category() { return $this->belongsTo(ActivityCategory::class, 'category_id'); }
    public function featuredMedia() { return $this->belongsTo(Media::class, 'featured_media_id'); }
}
