<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:100'],
            'role'        => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'tags'        => ['nullable', 'string', 'max:255'],
        ]);

        Experience::create($validated);

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Data pengalaman berhasil ditambahkan.');
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:100'],
            'role'        => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'tags'        => ['nullable', 'string', 'max:255'],
        ]);

        $experience->update($validated);

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Data pengalaman diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Data pengalaman dihapus.');
    }
}
