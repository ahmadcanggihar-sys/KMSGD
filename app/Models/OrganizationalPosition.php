<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationalPosition extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'slug', 'sort_order'];

    public function leadershipMembers() { return $this->hasMany(LeadershipMember::class, 'position_id'); }
}
