<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FormerLeadershipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'bio' => $this->bio, 'position' => $this->whenLoaded('position'), 'period' => $this->whenLoaded('period')];
    }
}
