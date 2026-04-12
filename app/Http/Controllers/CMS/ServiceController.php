<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Service;
use App\Models\cms\Tag;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['createdBy', 'tags'])->orderBy('id')->paginate(10);

        return view('cms.service.index', compact('services'));
    }

    public function create()
    {
        $tags = Tag::where('is_active', true)->orderBy('tag')->get();

        return view('cms.service.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $service = new Service();
        $service->title = $request->title;
        $service->description = $request->description;
        $service->image = $request->image;
        $service->image_alt = $request->image_alt;
        $service->url = $request->url;
        $service->reverse = $request->boolean('reverse');
        $service->created_by = auth()->id();
        $service->save();
        $service->tags()->sync($request->tags ?? []);

        return redirect()->route('service.index')->with('success', 'Service created successfully.');
    }

    public function createOrUpdateData(Service $service, Request $request): Service
    {
        $service->title = $request->title;
        $service->description = $request->description;
        $service->image = $request->image;
        $service->image_alt = $request->image_alt;
        $service->url = $request->url;
        $service->reverse = $request->boolean('reverse');
        $service->save();
        $service->tags()->sync($request->tags ?? []);

        return $service;
    }

    public function edit(string $id)
    {
        $service = Service::with('tags')->findOrFail($id);
        $tags = Tag::where('is_active', true)->orderBy('tag')->get();

        return view('cms.service.edit', compact('service', 'tags'));
    }

    public function update(Request $request, string $id)
    {
        $service = Service::findOrFail($id);
        $this->createOrUpdateData($service, $request);

        return redirect()->route('service.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Service deleted successfully.');
    }
}
