<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Social;
use App\Models\cms\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('socials')->orderBy('id')->paginate(10);

        return view('cms.team.index', compact('teams'));
    }

    public function create()
    {
        $socials = Social::orderBy('name')->get();

        return view('cms.team.create', compact('socials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:255'],
            'social_urls' => ['nullable', 'array'],
            'social_urls.*' => ['nullable', 'string', 'max:255'],
        ]);

        $team = Team::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'photo' => $validated['photo'] ?? null,
        ]);

        $team->socials()->sync($this->buildSocialSyncData($request->input('social_urls', [])));

        return redirect()->route('team.index')->with('success', 'Team member created successfully.');
    }

    public function edit(string $id)
    {
        $team = Team::with('socials')->findOrFail($id);
        $socials = Social::orderBy('name')->get();

        return view('cms.team.edit', compact('team', 'socials'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:255'],
            'social_urls' => ['nullable', 'array'],
            'social_urls.*' => ['nullable', 'string', 'max:255'],
        ]);

        $team = Team::findOrFail($id);
        $team->name = $validated['name'];
        $team->role = $validated['role'];
        $team->photo = $validated['photo'] ?? null;
        $team->save();

        $team->socials()->sync($this->buildSocialSyncData($request->input('social_urls', [])));

        return redirect()->route('team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(string $id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('team.index')->with('success', 'Team member deleted successfully.');
    }

    protected function buildSocialSyncData(array $socialUrls): array
    {
        $syncData = [];

        foreach ($socialUrls as $socialId => $url) {
            $url = trim((string) $url);

            if ($url === '') {
                continue;
            }

            $syncData[(int) $socialId] = ['url' => $url];
        }

        return $syncData;
    }
}
