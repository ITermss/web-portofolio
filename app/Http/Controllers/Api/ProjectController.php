<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published');

        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = trim((string) $request->query('search'));

            $q->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('judul', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        });

        $query->when($request->filled('category'), function ($q) use ($request) {
            $category = $request->query('category');

            $q->whereHas('category', function ($categoryQuery) use ($category) {
                $categoryQuery->where('slug', $category);
            });
        });

        $query->when($request->filled('technology'), function ($q) use ($request) {
            $technology = $request->query('technology');

            $q->whereHas('technologies', function ($technologyQuery) use ($technology) {
                $technologyQuery->where('slug', $technology);
            });
        });

        $projects = $query
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        return new ProjectResource($project->load(['category', 'technologies']));
    }
}
