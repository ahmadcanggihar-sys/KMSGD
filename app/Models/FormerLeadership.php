<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormerLeadership extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'former_leadership';
    protected $fillable = ['period_id', 'position_id', 'image_id', 'name', 'bio', 'sort_order'];

    public function period() { return $this->belongsTo(LeadershipPeriod::class, 'period_id'); }
    public function position() { return $this->belongsTo(OrganizationalPosition::class, 'position_id'); }
    public function image() { return $this->belongsTo(Media::class, 'image_id'); }
}
