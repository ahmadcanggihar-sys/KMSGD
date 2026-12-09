<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialBody extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['image_id', 'name', 'slug', 'description', 'programs', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function image() { return $this->belongsTo(Media::class, 'image_id'); }
}
