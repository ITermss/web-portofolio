<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'level' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        Skill::create($validated);

        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.featured');

        return back()->with('success', 'Skill berhasil ditambahkan.');
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'level' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $skill->update($validated);

        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.featured');

        return back()->with('success', 'Skill diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.featured');

        return back()->with('success', 'Skill dihapus.');
    }
}
