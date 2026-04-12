<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Social;
use Illuminate\Http\Request;

class SocialController extends Controller
{
    public function index()
    {
        $socials = Social::orderBy('id')->paginate(10);

        return view('cms.social.index', compact('socials'));
    }

    public function create()
    {
        return view('cms.social.create');
    }

    public function store(Request $request)
    {
        $social = new Social();
        $social->name = $request->name;
        $social->url = $request->url;
        $social->save();

        return redirect()->route('social.index')->with('success', 'Social created successfully.');
    }

    public function edit(string $id)
    {
        $social = Social::findOrFail($id);

        return view('cms.social.edit', compact('social'));
    }

    public function update(Request $request, string $id)
    {
        $social = Social::findOrFail($id);
        $social->name = $request->name;
        $social->url = $request->url;
        $social->save();

        return redirect()->route('social.index')->with('success', 'Social updated successfully.');
    }

    public function destroy(string $id)
    {
        $social = Social::findOrFail($id);
        $social->delete();

        return redirect()->route('social.index')->with('success', 'Social deleted successfully.');
    }
}
