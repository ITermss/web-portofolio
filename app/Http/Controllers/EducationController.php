<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'degree'      => ['required', 'string', 'max:255'],
            'faculty'     => ['nullable', 'string', 'max:255'],
            'location'    => ['nullable', 'string', 'max:255'],
            'period'      => ['nullable', 'string', 'max:100'],
            'status_text' => ['nullable', 'string', 'max:255'],
            'badge_code'  => ['nullable', 'string', 'max:20'],
        ]);

        Education::create($validated);

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Data pendidikan berhasil ditambahkan.');
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'degree'      => ['required', 'string', 'max:255'],
            'faculty'     => ['nullable', 'string', 'max:255'],
            'location'    => ['nullable', 'string', 'max:255'],
            'period'      => ['nullable', 'string', 'max:100'],
            'status_text' => ['nullable', 'string', 'max:255'],
            'badge_code'  => ['nullable', 'string', 'max:20'],
        ]);

        $education->update($validated);

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Data pendidikan diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Data pendidikan dihapus.');
    }
}
