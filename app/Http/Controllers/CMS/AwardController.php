<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Award;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        $awards = Award::orderByDesc('year')->orderBy('id')->paginate(10);

        return view('cms.award.index', compact('awards'));
    }

    public function create()
    {
        return view('cms.award.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'digits:4'],
        ]);

        Award::create($validated);

        return redirect()->route('award.index')->with('success', 'Award created successfully.');
    }

    public function edit(string $id)
    {
        $award = Award::findOrFail($id);

        return view('cms.award.edit', compact('award'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'digits:4'],
        ]);

        $award = Award::findOrFail($id);
        $award->update($validated);

        return redirect()->route('award.index')->with('success', 'Award updated successfully.');
    }

    public function destroy(string $id)
    {
        $award = Award::findOrFail($id);
        $award->delete();

        return redirect()->route('award.index')->with('success', 'Award deleted successfully.');
    }
}
