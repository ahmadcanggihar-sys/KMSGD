<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['image_id', 'name', 'slug', 'description', 'programs', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function image() { return $this->belongsTo(Media::class, 'image_id'); }
    public function leadershipMembers() { return $this->hasMany(LeadershipMember::class); }
}
