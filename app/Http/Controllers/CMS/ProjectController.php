<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Project;
use Illuminate\Http\Request;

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
        $project->image = $request->image;
        $project->image_alt = $request->image_alt;
        $project->date = $request->date;
        $project->created_by = auth()->id();
        $project->save();

        return redirect()->route('project.index')->with('success', 'Project created successfully.');
    }

    public function createOrUpdateData(Project $project, Request $request): Project
    {
        $project->title = $request->title;
        $project->category = $request->category;
        $project->description = $request->description;
        $project->url = $request->url;
        $project->image = $request->image;
        $project->image_alt = $request->image_alt;
        $project->date = $request->date;
        $project->save();

        return $project;
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('cms.project.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);
        $this->createOrUpdateData($project, $request);

        return redirect()->route('project.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('project.index')->with('success', 'Project deleted successfully.');
    }
}
