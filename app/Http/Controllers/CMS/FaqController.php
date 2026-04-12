<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\Models\cms\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('id')->paginate(10);

        return view('cms.faq.index', compact('faqs'));
    }

    public function create()
    {
        return view('cms.faq.create');
    }

    public function store(Request $request)
    {
        $faq = new Faq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->is_active = $request->boolean('is_active');
        $faq->save();

        return redirect()->route('faq.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(string $id)
    {
        $faq = Faq::findOrFail($id);

        return view('cms.faq.edit', compact('faq'));
    }

    public function update(Request $request, string $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->is_active = $request->boolean('is_active');
        $faq->save();

        return redirect()->route('faq.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(string $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('faq.index')->with('success', 'FAQ deleted successfully.');
    }
}
