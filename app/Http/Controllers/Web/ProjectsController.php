<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Page;
use App\Models\cms\Project;
use Illuminate\Support\Str;

class ProjectsController extends Controller
{
    public function index()
    {
        $projectPage = Page::findByName('Projects');
        $projectCollection = Project::query()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        $featuredProject = $projectCollection->first();

        $projects = $projectCollection
            ->skip($featuredProject ? 1 : 0)
            ->map(function ($project) {
                return [
                    'title' => $project->title,
                    'category' => $project->category,
                    'year' => $project->date?->format('Y') ?? '-',
                    'date' => $project->date?->format('M j, Y') ?? null,
                    'description' => $project->description,
                    'slug' => $project->url,
                    'image' => $project->image,
                    'image_url' => $this->resolveImageUrl($project->image),
                    'image_alt' => $project->image_alt,
                ];
            })
            ->toArray();

        $featuredProject = $featuredProject ? [
            'title' => $featuredProject->title,
            'category' => $featuredProject->category,
            'year' => $featuredProject->date?->format('Y') ?? '-',
            'date' => $featuredProject->date?->format('M j, Y') ?? null,
            'description' => $featuredProject->description,
            'slug' => $featuredProject->url,
            'image' => $featuredProject->image,
            'image_url' => $this->resolveImageUrl($featuredProject->image),
            'image_alt' => $featuredProject->image_alt,
        ] : null;

        $categories = collect($projects)
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->prepend('All Projects')
            ->toArray();



        return view('web.projects', compact(
            'featuredProject',
            'categories',
            'projects',
            'projectPage'
        ));
    }

    public function show(string $url)
    {
        $project = Project::query()->where('url', $url)->firstOrFail();

        $relatedProjects = Project::query()
            ->whereKeyNot($project->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(function ($relatedProject) {
                return [
                    'title' => $relatedProject->title,
                    'category' => $relatedProject->category,
                    'year' => $relatedProject->date?->format('Y') ?? '-',
                    'date' => $relatedProject->date?->format('M j, Y') ?? null,
                    'description' => $relatedProject->description,
                    'slug' => $relatedProject->url,
                    'image' => $relatedProject->image,
                    'image_url' => $this->resolveImageUrl($relatedProject->image),
                    'image_alt' => $relatedProject->image_alt,
                ];
            })
            ->toArray();

        return view('web.project-show', [
            'project' => [
                'title' => $project->title,
                'category' => $project->category,
                'year' => $project->date?->format('Y') ?? '-',
                'date' => $project->date?->format('M j, Y') ?? null,
                'description' => $project->description,
                'slug' => $project->url,
                'image' => $project->image,
                'image_url' => $this->resolveImageUrl($project->image),
                'image_alt' => $project->image_alt,
            ],
            'relatedProjects' => $relatedProjects,
        ]);
    }

    protected function resolveImageUrl(?string $image): ?string
    {
        if (blank($image)) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        return asset($image);
    }
}
