<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Page;
use App\Models\cms\PageDetail;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageDetailController extends Controller
{
    public function index(Page $page)
    {
        $details = $page->details()->with('createdBy')->orderBy('id')->paginate(10);

        return view('cms.page.detail.index', compact('page', 'details'));
    }

    public function store(Request $request, Page $page)
    {
        $request->validate([
            'name'        => ['nullable', 'string', 'max:255'],
            'heading'     => ['nullable', 'string', 'max:255'],
            'url'         => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_alt'   => ['nullable', 'string', 'max:255'],
        ]);

        $detail              = new PageDetail();
        $detail->page_id     = $page->id;
        $detail->name        = $request->name;
        $detail->heading     = $request->heading;
        $detail->url         = $request->url;
        $detail->description = $request->description;
        $detail->image       = $this->storePageDetailImage($request);
        $detail->image_alt   = $request->image_alt;
        $detail->created_by  = auth()->id();
        $detail->save();

        return redirect()->route('page.detail.index', $page)->with('success', 'Detail added successfully.');
    }

    public function create(Page $page)
    {
        return view('cms.page.detail.create', compact('page'));
    }

    public function edit(Page $page, PageDetail $detail)
    {
        return view('cms.page.detail.edit', compact('page', 'detail'));
    }

    public function update(Request $request, Page $page, PageDetail $detail)
    {
        $request->validate([
            'name'        => ['nullable', 'string', 'max:255'],
            'heading'     => ['nullable', 'string', 'max:255'],
            'url'         => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_alt'   => ['nullable', 'string', 'max:255'],
        ]);

        $detail->name        = $request->name;
        $detail->heading     = $request->heading;
        $detail->url         = $request->url;
        $detail->description = $request->description;
        $detail->image       = $this->storePageDetailImage($request, $detail->image);
        $detail->image_alt   = $request->image_alt;
        $detail->save();

        return redirect()->route('page.detail.index', $page)->with('success', 'Detail updated successfully.');
    }

    public function destroy(Page $page, PageDetail $detail)
    {
        $detail->delete();

        return redirect()->route('page.detail.index', $page)->with('success', 'Detail deleted successfully.');
    }

    protected function storePageDetailImage(Request $request, ?string $currentImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $imageFile = $request->file('image_file');
            $directory = public_path('uploads/page-detail');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $baseName = $request->name ?: $request->heading ?: pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $imageFile->getClientOriginalExtension();
            $filename = Str::slug($baseName);

            if (blank($filename)) {
                $filename = 'page-detail-image';
            }

            $filename .= '-' . now()->format('YmdHis') . '.' . $extension;

            $imageFile->move($directory, $filename);

            if ($currentImage && Str::startsWith($currentImage, 'uploads/page-detail/')) {
                $oldImagePath = public_path($currentImage);

                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            return 'uploads/page-detail/' . $filename;
        }

        return $currentImage;
    }
}
