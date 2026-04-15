<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Project;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('createdBy')->orderBy('id')->paginate(10);

        return view('cms.project.index', compact('projects'));
    }

    public function create()
    {
        return view('cms.project.create');
    }

    public function store(Request $request)
    {
        $project = new Project();
        $project->title = $request->title;
        $project->category = $request->category;
        $project->description = $request->description;
        $project->url = $request->url;
        $project->image = $this->storeProjectImage($request);
        $project->image_alt = $request->image_alt;
        $project->date = $request->date;
        $project->created_by = auth()->id();
        $project->save();

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('cms.project.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);
        $project->title = $request->title;
        $project->category = $request->category;
        $project->description = $request->description;
        $project->url = $request->url;
        $project->image = $this->storeProjectImage($request, $project->image);
        $project->image_alt = $request->image_alt;
        $project->date = $request->date;
        $project->save();

        return redirect()->route('project.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
    }

    protected function storeProjectImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/project');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($request->title ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME));

            if (blank($filename)) {
                $filename = 'project-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/project/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/project/' . $filename;
        }

        return filled($request->image) ? $request->image : $currentImage;
    }
}
