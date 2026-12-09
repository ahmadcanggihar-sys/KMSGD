<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Founder;
use App\Models\LeadershipPeriod;
use App\Models\SpecialBody;
use Inertia\Inertia;
use Inertia\Response;

class PublicOrganizationController extends Controller
{
    public function structure(): Response
    {
        $period = LeadershipPeriod::query()->where('is_current', true)->with(['members.position', 'members.department', 'formerLeadership.position', 'formerLeadership.period'])->first();
        return Inertia::render('Public/Structure', [
            'period' => $period?->name,
            'members' => $period?->members->map(fn ($member): array => ['name' => $member->name, 'bio' => $member->bio, 'position' => $member->position?->title, 'department' => $member->department?->name])->values() ?? [],
            'formerLeadership' => $period?->formerLeadership->map(fn ($member): array => ['name' => $member->name, 'bio' => $member->bio, 'position' => $member->position?->title, 'period' => $member->period?->name])->values() ?? [],
            'specialBodies' => SpecialBody::query()->where('is_active', true)->orderBy('sort_order')->get()->map(fn (SpecialBody $body): array => ['name' => $body->name, 'description' => $body->description, 'programs' => $body->programs])->values(),
        ]);
    }

    public function departments(): Response
    {
        return Inertia::render('Public/Departments', [
            'items' => Department::query()->where('is_active', true)->with('leadershipMembers')->orderBy('sort_order')->get()->map(fn (Department $department): array => ['name' => $department->name, 'description' => $department->description, 'programs' => $department->programs, 'members' => $department->leadershipMembers->map(fn ($member): string => $member->name)->values()])->values(),
        ]);
    }

    public function founders(): Response
    {
        return Inertia::render('Public/Founders', [
            'items' => Founder::query()->with('image')->orderBy('sort_order')->get()->map(fn (Founder $founder): array => ['name' => $founder->name, 'title' => $founder->title, 'bio' => $founder->bio])->values(),
        ]);
    }
}
