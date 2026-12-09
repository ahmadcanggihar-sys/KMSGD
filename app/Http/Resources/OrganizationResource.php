<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'starts_on' => $this->starts_on, 'ends_on' => $this->ends_on, 'is_current' => $this->is_current, 'members' => LeadershipMemberResource::collection($this->whenLoaded('members')), 'former_leadership' => FormerLeadershipResource::collection($this->whenLoaded('formerLeadership'))];
    }
}
