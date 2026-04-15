<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Blog;
use App\Models\cms\BlogCategory;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['image'] = $this->storeBlogImage($request);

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
            'image_alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $blog = Blog::findOrFail($id);
        $validated['image'] = $this->storeBlogImage($request, $blog->image);
        $blog->update($validated);

        return redirect()->route('blog.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Blog deleted successfully.');
    }

    protected function storeBlogImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/blog');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($request->title ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME));

            if (blank($filename)) {
                $filename = 'blog-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/blog/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/blog/' . $filename;
        }

        return $currentImage;
    }
}
