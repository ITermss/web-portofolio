<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    private function rememberCollection(string $key, int $ttl, string $modelClass, callable $resolver): Collection
    {
        $items = Cache::remember($key, $ttl, $resolver);

        // Reset cache jika isi korup atau bukan koleksi model yang diharapkan
        if (! $items instanceof Collection || ($items->isNotEmpty() && ! $items->first() instanceof $modelClass)) {
            Cache::forget($key);
            $items = Cache::remember($key, $ttl, $resolver);
        }

        return $items;
    }

    private function fetchFeaturedProjects(): Collection
    {
        $featured = Project::with(['category', 'skills'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        if ($featured->isNotEmpty()) {
            return $featured;
        }

        return Project::with(['category', 'skills'])
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();
    }

    public function index()
    {
        $featured = $this->rememberCollection(
            'portfolio.featured',
            1800,
            Project::class,
            fn () => $this->fetchFeaturedProjects()
        );

        $skills = $this->rememberCollection(
            'portfolio.skills',
            3600,
            Skill::class,
            fn () => Skill::orderBy('name')->get()
        );

        return view('home', [
            'projects' => $featured,
            'featured' => $featured,
            'skills'   => $skills,
        ]);
    }

    public function about()
    {
        $skills = $this->rememberCollection(
            'portfolio.skills',
            3600,
            Skill::class,
            fn () => Skill::orderBy('name')->get()
        );

        return view('about', compact('skills'));
    }

    public function education()
    {
        $educations = $this->rememberCollection(
            'portfolio.educations',
            3600,
            Education::class,
            fn () => Schema::hasTable('educations')
                ? Education::orderBy('sort_order')->orderBy('id')->get()
                : collect()
        );

        return view('education', compact('educations'));
    }

    public function experience()
    {
        $experiences = $this->rememberCollection(
            'portfolio.experiences',
            3600,
            Experience::class,
            fn () => Schema::hasTable('experiences')
                ? Experience::orderBy('sort_order')->orderBy('id')->get()
                : collect()
        );

        return view('experience', compact('experiences'));
    }
}
