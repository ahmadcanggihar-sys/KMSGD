<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Founder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['image_id', 'name', 'title', 'bio', 'sort_order'];

    public function image() { return $this->belongsTo(Media::class, 'image_id'); }
}
