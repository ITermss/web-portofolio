<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function projects(Request $request)
    {
        $query = Project::with([
            'category',
            'technologies',
        ])
            ->where('status', 'published');

        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = trim($request->query('search'));

            $q->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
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

        switch ($request->query('sort', 'terbaru')) {
            case 'terlama':
                $query->orderBy('project_date')
                    ->orderBy('created_at');
                break;

            case 'judul':
            case 'az':
                $query->orderBy('judul', 'asc');
                break;

            case 'za':
                $query->orderBy('judul', 'desc');
                break;

            case 'tanggal':
                $query->orderByDesc('project_date')
                    ->orderByDesc('created_at');
                break;

            default:
                $query->latest();
                break;
        }

        $projects = $query
            ->paginate(9)
            ->withQueryString();

        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get()
        );

        if (! $categories instanceof Collection || ($categories->isNotEmpty() && ! $categories->first() instanceof Category)) {
            Cache::forget('portfolio.categories');
            $categories = Cache::remember('portfolio.categories', 3600, fn () =>
                Category::orderBy('name')->get()
            );
        }

        $technologies = Technology::orderBy('name')->get();

        $totalResults = $projects->total();

        return view('portfolio.projects', compact(
            'projects',
            'categories',
            'technologies',
            'totalResults'
        ));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load([
            'category',
            'technologies',
            'images',
        ]);

        return view('portfolio.project', compact('project'));
    }
}
