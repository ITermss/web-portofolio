<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $sort = (string) $request->query('sort', 'latest');
        $perPage = (int) $request->query('per_page', 10);

        if (! in_array($perPage, [5, 10, 25], true)) {
            $perPage = 10;
        }

        $query = Project::with([
            'category',
            'technologies',
            'skills',
        ])->withCount('images');

        $query->when($search !== '', function ($q) use ($search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        });

        $query->when(in_array($status, ['draft', 'published'], true), function ($q) use ($status) {
            $q->where('status', $status);
        });

        switch ($sort) {
            case 'oldest':
            case 'terlama':
                $sort = 'oldest';
                $query->oldest();
                break;

            case 'title_asc':
            case 'judul':
            case 'az':
                $sort = 'title_asc';
                $query->orderBy('judul', 'asc');
                break;

            case 'title_desc':
            case 'za':
                $sort = 'title_desc';
                $query->orderBy('judul', 'desc');
                break;

            case 'tanggal':
                $query->orderByDesc('project_date')->latest();
                break;

            case 'latest':
            case 'terbaru':
            default:
                $sort = 'latest';
                $query->latest();
                break;
        }

        $projects = $query
            ->paginate($perPage)
            ->withQueryString();

        return view('projects.index', compact(
            'projects',
            'search',
            'status',
            'sort',
            'perPage'
        ));
    }

    private function cachedCollection(string $key, string $modelClass, callable $resolver): Collection
    {
        $items = Cache::remember($key, 3600, $resolver);

        if (! $items instanceof Collection || ($items->isNotEmpty() && ! $items->first() instanceof $modelClass)) {
            Cache::forget($key);
            $items = Cache::remember($key, 3600, $resolver);
        }

        return $items;
    }

    public function create()
    {
        return view('projects.create', [
            'categories'   => $this->cachedCollection('portfolio.categories', Category::class, fn () => Category::orderBy('name')->get()),
            'skills'       => $this->cachedCollection('portfolio.skills', Skill::class, fn () => Skill::orderBy('name')->get()),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        DB::transaction(function () use ($request, $validated) {
            $data = collect($validated)
                ->except(['thumbnail', 'images', 'captions', 'skill_ids', 'technology_ids'])
                ->all();
            $data['is_featured'] = $request->boolean('is_featured');

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
            }

            $project = Project::create($data);

            if (! empty($validated['skill_ids'])) {
                $project->skills()->sync($validated['skill_ids']);
            }
            if (! empty($validated['technology_ids'])) {
                $project->technologies()->sync($validated['technology_ids']);
            }

            foreach ($request->file('images', []) as $index => $file) {
                $project->images()->create([
                    'image'      => $file->store('projects/gallery', 'public'),
                    'caption'    => $request->input("captions.{$index}"),
                    'sort_order' => $index,
                ]);
            }
        });

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project berhasil ditambahkan.');
    }

    public function publicShow(string $slug)
    {
        $project = Project::published()
            ->with(['images', 'category', 'skills', 'technologies'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('projects.public-show', compact('project'));
    }

    public function show(Project $project)
    {
        $project->load('images', 'category', 'skills', 'technologies');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load('images', 'skills', 'technologies');
        return view('projects.edit', [
            'project'      => $project,
            'categories'   => $this->cachedCollection('portfolio.categories', Category::class, fn () => Category::orderBy('name')->get()),
            'skills'       => $this->cachedCollection('portfolio.skills', Skill::class, fn () => Skill::orderBy('name')->get()),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request);

        $oldThumbnail = $project->thumbnail;
        $newThumbnail = null;
        if ($request->hasFile('thumbnail')) {
            $newThumbnail = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $newGalleryPaths = [];
        foreach ($request->file('images', []) as $file) {
            $newGalleryPaths[] = $file->store('projects/gallery', 'public');
        }

        if ($project->images()->count() + count($newGalleryPaths) > 10) {
            foreach ($newGalleryPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }
            return back()->withErrors(['images' => 'Total gambar gallery maksimal 10 per project.'])->withInput();
        }

        DB::transaction(function () use ($request, $project, $validated, $newThumbnail, $newGalleryPaths) {
            $data = collect($validated)
                ->except(['thumbnail', 'images', 'captions', 'skill_ids', 'technology_ids'])
                ->all();
            $data['is_featured'] = $request->boolean('is_featured');

            if ($newThumbnail) {
                $data['thumbnail'] = $newThumbnail;
            }
            $project->update($data);
            $project->skills()->sync($validated['skill_ids'] ?? []);
            $project->technologies()->sync($validated['technology_ids'] ?? []);

            foreach ($newGalleryPaths as $path) {
                $project->images()->create(['image' => $path]);
            }
        });

        if ($newThumbnail && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    private function validateProject(Request $request): array
    {
        return $request->validate([
            'judul'            => ['required', 'string', 'min:5', 'max:255'],
            'short_description'=> ['nullable', 'string', 'max:255'],
            'deskripsi'        => ['required', 'string', 'min:10'],
            'status'           => ['required', 'in:draft,published'],
            'category_id'      => ['nullable', 'exists:categories,id'],
            'project_date'     => ['nullable', 'date'],
            'project_url'      => ['nullable', 'url', 'max:255'],
            'repository_url'   => ['nullable', 'url', 'max:255'],
            'is_featured'      => ['nullable', 'boolean'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=300'],
            'images'           => ['nullable', 'array', 'max:10'],
            'images.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'captions'         => ['nullable', 'array'],
            'captions.*'       => ['nullable', 'string', 'max:255'],
            'skill_ids'        => ['nullable', 'array'],
            'skill_ids.*'      => ['exists:skills,id'],
            'technology_ids'   => ['nullable', 'array'],
            'technology_ids.*' => ['exists:technologies,id'],
        ]);
    }

    public function destroy(Project $project)
    {
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')->with('success', 'Project dipindahkan ke trash.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->latest()->get();
        return view('projects.trash', compact('projects'));
    }

    public function restore($id)
    {
        Project::withTrashed()->findOrFail($id)->restore();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')->with('success', 'Project dipulihkan.');
    }

    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()->with('images')->findOrFail($id);
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $project->forceDelete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')->with('success', 'Project dan seluruh file-nya dihapus permanen.');
    }

    public function publish(Project $project)
    {
        $project->update(['status' => 'published']);

        Cache::forget('portfolio.featured');

        return back()->with('success', 'Project berhasil dipublikasikan.');
    }

    public function deleteImage(Project $project, ProjectImage $image)
    {
        abort_unless($image->project_id === $project->id, 404);
        Storage::disk('public')->delete($image->image);
        $image->delete();
        return back()->with('success', 'Gambar gallery dihapus.');
    }

    public function updateImageCaption(Request $request, Project $project, ProjectImage $image)
    {
        abort_unless($image->project_id === $project->id, 404);
        $validated = $request->validate(['caption' => ['nullable', 'string', 'max:255']]);
        $image->update($validated);
        return back()->with('success', 'Caption gallery diperbarui.');
    }
}
