<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeadershipPeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'starts_on', 'ends_on', 'is_current'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'is_current' => 'boolean'];
    }

    public function members() { return $this->hasMany(LeadershipMember::class, 'period_id'); }
    public function formerLeadership() { return $this->hasMany(FormerLeadership::class, 'period_id'); }
}
