<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\OrganizationResource;
use App\Http\Resources\SpecialBodyResource;
use App\Models\LeadershipPeriod;
use App\Models\SpecialBody;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrganizationController
{
    public function index(): AnonymousResourceCollection
    {
        $periods = LeadershipPeriod::query()->with(['members.position', 'members.department', 'formerLeadership.position'])->orderByDesc('starts_on')->get();
        return OrganizationResource::collection($periods)->additional(['special_bodies' => SpecialBodyResource::collection(SpecialBody::query()->where('is_active', true)->orderBy('sort_order')->get())]);
    }
}
