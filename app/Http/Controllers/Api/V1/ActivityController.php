<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController
{
    public function index(Request $request)
    {
        $query = Activity::query()->published()->with('category');
        if ($request->filled('search')) $query->where('title', 'like', '%'.$request->string('search').'%');
        if ($request->boolean('upcoming')) $query->where('starts_at', '>=', now());
        $sort = in_array($request->input('sort'), ['starts_at', 'created_at', 'title'], true) ? $request->input('sort') : 'starts_at';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';
        return ActivityResource::collection($query->orderBy($sort, $direction)->paginate($request->integer('per_page', 12))->withQueryString());
    }

    public function show(Activity $activity): ActivityResource
    {
        abort_unless($activity->status === 'published', 404);
        return new ActivityResource($activity->load('category'));
    }
}
