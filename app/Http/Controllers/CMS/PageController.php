<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::withCount('details')->with('createdBy')->orderBy('id')->paginate(10);

        return view('cms.page.index', compact('pages'));
    }

    public function create()
    {
        return view('cms.page.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $page             = new Page();
        $page->name       = $request->name;
        $page->is_active  = $request->boolean('is_active');
        $page->created_by = auth()->id();
        $page->save();

        return redirect()->route('page.index')->with('success', 'Page created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $page = Page::findOrFail($id);

        return view('cms.page.edit', compact('page'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $page            = Page::findOrFail($id);
        $page->name      = $request->name;
        $page->is_active = $request->boolean('is_active');
        $page->save();

        return redirect()->route('page.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(string $id)
    {
        $page = Page::findOrFail($id);
        $page->delete();

        return redirect()->route('page.index')->with('success', 'Page deleted successfully.');
    }
}
