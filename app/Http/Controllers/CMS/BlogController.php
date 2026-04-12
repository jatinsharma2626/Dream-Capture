<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Blog;
use App\Models\cms\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category')->orderBy('id')->paginate(10);

        return view('cms.blog.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::query()->orderBy('name')->get();

        return view('cms.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'date' => ['nullable', 'date'],
            'url' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Blog::create($validated);

        return redirect()->route('blog.index')->with('success', 'Blog created successfully.');
    }

    public function show(string $id)
    {
       //
    }

    public function edit(string $id)
    {
        $blog = Blog::findOrFail($id);
        $categories = BlogCategory::query()->orderBy('name')->get();

        return view('cms.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'date' => ['nullable', 'date'],
            'url' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $blog = Blog::findOrFail($id);
        $blog->update($validated);

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully.');
    }
}
