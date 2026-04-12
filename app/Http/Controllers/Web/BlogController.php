<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Blog;
use App\Models\cms\Page;

class BlogController extends Controller
{
    public function index()
    {
        $blogPage = Page::findByName('Blog');
        $blogCollection = Blog::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $featuredPostModel = $blogCollection->first();

        $featuredPost = $featuredPostModel ? [
            'title' => $featuredPostModel->title,
            'desc' => $featuredPostModel->description,
            'category' => $featuredPostModel->category?->name,
            'date' => $featuredPostModel->date?->format('M j, Y'),
            'slug' => $featuredPostModel->url,
            'image' => $featuredPostModel->image,
            'image_alt' => $featuredPostModel->image_alt,
        ] : null;

        $posts = $blogCollection
            ->skip($featuredPostModel ? 1 : 0)
            ->map(function ($blog) {
                return [
                    'title' => $blog->title,
                    'category' => $blog->category?->name,
                    'date' => $blog->date?->format('M j, Y'),
                    'slug' => $blog->url,
                    'has_image' => filled($blog->image),
                    'image' => $blog->image,
                    'image_alt' => $blog->image_alt,
                ];
            })
            ->toArray();

        $categories = collect($posts)
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->prepend('All Articles')
            ->toArray();


        return view('web.blog', compact('blogPage',
            'featuredPost', 'categories', 'posts'
        ));
    }

    public function show(string $url)
    {
        $blog = Blog::query()
            ->with('category')
            ->where('url', $url)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedPosts = Blog::query()
            ->with('category')
            ->where('is_active', true)
            ->whereKeyNot($blog->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(function ($relatedBlog) {
                return [
                    'title' => $relatedBlog->title,
                    'category' => $relatedBlog->category?->name,
                    'date' => $relatedBlog->date?->format('M j, Y'),
                    'slug' => $relatedBlog->url,
                    'image' => $relatedBlog->image,
                    'image_alt' => $relatedBlog->image_alt,
                ];
            })
            ->toArray();

        return view('web.blog-show', [
            'blog' => [
                'title' => $blog->title,
                'category' => $blog->category?->name,
                'date' => $blog->date?->format('M j, Y'),
                'description' => $blog->description,
                'image' => $blog->image,
                'image_alt' => $blog->image_alt,
            ],
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
