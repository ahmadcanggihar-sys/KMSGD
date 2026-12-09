<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\DepartmentResource;
use App\Models\Department;

class DepartmentController
{
    public function index()
    {
        return DepartmentResource::collection(Department::query()->where('is_active', true)->with('leadershipMembers')->orderBy('sort_order')->get());
    }

    public function show(Department $department): DepartmentResource
    {
        abort_unless($department->is_active, 404);
        return new DepartmentResource($department->load('leadershipMembers'));
    }
}
