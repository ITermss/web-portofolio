<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const CACHE_KEYS = [
        'portfolio.featured'    => 'Featured Projects (Home)',
        'portfolio.categories'  => 'Daftar Kategori (Dropdown)',
        'portfolio.skills'      => 'Daftar Skills (Home & About)',
        'portfolio.educations'  => 'Data Educations (/education)',
        'portfolio.experiences' => 'Data Experiences (/experience)',
    ];

    public function index(): View
    {
        $totalProjects = Project::count();
        $publishedProjects = Project::where('status', 'published')->count();
        $draftProjects = Project::where('status', 'draft')->count();

        $hasContactsTable = Schema::hasTable('contacts');
        $totalMessages = $hasContactsTable ? Contact::count() : 0;
        $unreadMessages = $hasContactsTable ? Contact::where('is_read', false)->count() : 0;

        $pendingJobs = Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0;
        $failedJobs = Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0;

        $cacheStatuses = [];
        foreach (self::CACHE_KEYS as $key => $label) {
            $cacheStatuses[] = [
                'key'    => $key,
                'label'  => $label,
                'active' => Cache::has($key),
            ];
        }

        return view('dashboard', [
            'totalProjects'     => $totalProjects,
            'publishedProjects' => $publishedProjects,
            'draftProjects'     => $draftProjects,
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'totalMessages'     => $totalMessages,
            'unreadMessages'    => $unreadMessages,
            'pendingJobs'       => $pendingJobs,
            'failedJobs'        => $failedJobs,
            'cacheStatuses'     => $cacheStatuses,
            'topSkills'         => Skill::withCount('projects')->orderByDesc('projects_count')->orderBy('name')->take(5)->get(),
            'categories'        => Category::withCount('projects')->orderBy('name')->get(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),
        ]);
    }

    public function clearCache(Request $request): RedirectResponse
    {
        $key = $request->input('key');

        if ($key && array_key_exists($key, self::CACHE_KEYS)) {
            Cache::forget($key);

            return back()->with('success', "Cache '{$key}' berhasil dibersihkan.");
        }

        foreach (array_keys(self::CACHE_KEYS) as $cacheKey) {
            Cache::forget($cacheKey);
        }

        return back()->with('success', 'Seluruh cache portfolio berhasil dibersihkan.');
    }
}
