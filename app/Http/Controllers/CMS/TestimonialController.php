<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Testimonial;
use Illuminate\Http\Request;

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
        $testimonial->image = $request->image;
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
        $testimonial->image = $request->image;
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
}
