<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('id')->paginate(10);

        return view('cms.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('cms.blog.create');
    }

    public function store(Request $request)
    {
        $blog              = new Blog();
        $blog->name        = $request->name;
        $blog->url         = $request->url;
        $blog->description = $request->description;
        $blog->is_active   = $request->boolean('is_active');
        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog created successfully.');
    }

    public function show(string $id)
    {
       //
    }

    public function edit(string $id)
    {
        $blog = Blog::findOrFail($id);

        return view('cms.blog.edit', compact('blog'));
    }

    public function update(Request $request, string $id)
    {
        $blog              = Blog::findOrFail($id);
        $blog->name        = $request->name;
        $blog->url         = $request->url;
        $blog->description = $request->description;
        $blog->is_active   = $request->boolean('is_active');
        $blog->save();

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully.');
    }
}
