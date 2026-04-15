<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Testimonial;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::with('createdBy')->orderBy('id')->paginate(10);

        return view('cms.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('cms.testimonial.create');
    }

    public function store(Request $request)
    {
        $testimonial = new Testimonial();
        $testimonial->name = $request->name;
        $testimonial->description = $request->description;
        $testimonial->quote = $request->quote;
        $testimonial->role = $request->role;
        $testimonial->metric = $request->metric;
        $testimonial->metric_label = $request->metric_label;
        $testimonial->url = $request->url;
        $testimonial->image = $this->storeTestimonialImage($request);
        $testimonial->image_alt = $request->image_alt;
        $testimonial->created_by = auth()->id();
        $testimonial->save();

        return redirect()->route('testimonial.index')->with('success', 'Testimonial created successfully.');
    }

    public function createOrUpdateData(Testimonial $testimonial, Request $request): Testimonial
    {
        $testimonial->name = $request->name;
        $testimonial->description = $request->description;
        $testimonial->quote = $request->quote;
        $testimonial->role = $request->role;
        $testimonial->metric = $request->metric;
        $testimonial->metric_label = $request->metric_label;
        $testimonial->url = $request->url;
        $testimonial->image = $this->storeTestimonialImage($request, $testimonial->image);
        $testimonial->image_alt = $request->image_alt;
        $testimonial->save();

        return $testimonial;
    }

    public function edit(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('cms.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->createOrUpdateData($testimonial, $request);

        return redirect()->route('testimonial.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(string $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return redirect()->route('testimonial.index')->with('success', 'Testimonial deleted successfully.');
    }

    protected function storeTestimonialImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/testimonial');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($request->name ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME));

            if (blank($filename)) {
                $filename = 'testimonial-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/testimonial/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/testimonial/' . $filename;
        }

        return $currentImage;
    }
}
