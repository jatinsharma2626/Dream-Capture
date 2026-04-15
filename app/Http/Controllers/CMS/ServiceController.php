<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Service;
use App\Models\cms\Tag;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $service->image = $this->storeServiceImage($request);
        $service->image_alt = $request->image_alt;
        $service->url = $request->url;
        $service->reverse = $request->boolean('reverse');
        $service->created_by = auth()->id();
        $service->save();
        $service->tags()->sync($request->tags ?? []);

        return redirect()->route('service.index')->with('success', 'Service created successfully.');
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
        $service->title = $request->title;
        $service->description = $request->description;
        $service->image = $this->storeServiceImage($request, $service->image);
        $service->image_alt = $request->image_alt;
        $service->url = $request->url;
        $service->reverse = $request->boolean('reverse');
        $service->save();
        $service->tags()->sync($request->tags ?? []);

        return redirect()->route('service.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Service deleted successfully.');
    }

    protected function storeServiceImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/service');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($request->title ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME));

            if (blank($filename)) {
                $filename = 'service-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/service/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/service/' . $filename;
        }

        return filled($request->image) ? $request->image : $currentImage;
    }
}
