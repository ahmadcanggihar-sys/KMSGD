<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadershipMember extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['period_id', 'position_id', 'department_id', 'image_id', 'name', 'bio', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function period() { return $this->belongsTo(LeadershipPeriod::class, 'period_id'); }
    public function position() { return $this->belongsTo(OrganizationalPosition::class, 'position_id'); }
    public function department() { return $this->belongsTo(Department::class); }
    public function image() { return $this->belongsTo(Media::class, 'image_id'); }
}
