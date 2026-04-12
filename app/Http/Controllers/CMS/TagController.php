<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::orderBy('id')->paginate(10);

        return view('cms.tag.index', compact('tags'));
    }

    public function create()
    {
        return view('cms.tag.create');
    }

    public function store(Request $request)
    {
        $tag = new Tag();
        $tag->tag = $request->tag;
        $tag->is_active = $request->boolean('is_active');
        $tag->save();

        return redirect()->route('tag.index')->with('success', 'Tag created successfully.');
    }

    public function edit(string $id)
    {
        $tag = Tag::findOrFail($id);

        return view('cms.tag.edit', compact('tag'));
    }

    public function update(Request $request, string $id)
    {
        $tag = Tag::findOrFail($id);
        $tag->tag = $request->tag;
        $tag->is_active = $request->boolean('is_active');
        $tag->save();

        return redirect()->route('tag.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(string $id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->route('tag.index')->with('success', 'Tag deleted successfully.');
    }
}
