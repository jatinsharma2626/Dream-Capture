<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Page;
use App\Models\cms\PageDetail;
use Illuminate\Http\Request;

class PageDetailController extends Controller
{
    public function index(Page $page)
    {
        $details = $page->details()->with('createdBy')->latest()->paginate(10);

        return view('cms.page.detail.index', compact('page', 'details'));
    }

    public function store(Request $request, Page $page)
    {
        $request->validate([
            'name'        => ['nullable', 'string', 'max:255'],
            'heading'     => ['nullable', 'string', 'max:255'],
            'url'         => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $detail              = new PageDetail();
        $detail->page_id     = $page->id;
        $detail->name        = $request->name;
        $detail->heading     = $request->heading;
        $detail->url         = $request->url;
        $detail->description = $request->description;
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
        ]);

        $detail->name        = $request->name;
        $detail->heading     = $request->heading;
        $detail->url         = $request->url;
        $detail->description = $request->description;
        $detail->save();

        return redirect()->route('page.detail.index', $page)->with('success', 'Detail updated successfully.');
    }

    public function destroy(Page $page, PageDetail $detail)
    {
        $detail->delete();

        return redirect()->route('page.detail.index', $page)->with('success', 'Detail deleted successfully.');
    }
}
