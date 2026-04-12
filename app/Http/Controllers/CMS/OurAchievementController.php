<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\OurAchievement;
use Illuminate\Http\Request;

class OurAchievementController extends Controller
{
    public function index()
    {
        $ourAchievements = OurAchievement::orderByDesc('year')->orderBy('id')->paginate(10);

        return view('cms.our-achievement.index', compact('ourAchievements'));
    }

    public function create()
    {
        return view('cms.our-achievement.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'digits:4'],
        ]);

        OurAchievement::create($validated);

        return redirect()->route('our-achievement.index')->with('success', 'Our achievement created successfully.');
    }

    public function edit(string $id)
    {
        $ourAchievement = OurAchievement::findOrFail($id);

        return view('cms.our-achievement.edit', compact('ourAchievement'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'digits:4'],
        ]);

        $ourAchievement = OurAchievement::findOrFail($id);
        $ourAchievement->update($validated);

        return redirect()->route('our-achievement.index')->with('success', 'Our achievement updated successfully.');
    }

    public function destroy(string $id)
    {
        $ourAchievement = OurAchievement::findOrFail($id);
        $ourAchievement->delete();

        return redirect()->route('our-achievement.index')->with('success', 'Our achievement deleted successfully.');
    }
}
