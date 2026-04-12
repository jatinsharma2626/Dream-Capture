<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Faq;
use App\Models\cms\Page;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contactPage = Page::findByName('Contact');

        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function ($faq) {
                return [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ];
            })
            ->toArray();

        return view('web.contact', compact('contactPage','faqs'));
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'service' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // TODO: send email / save to DB
        // Mail::to('info@dreamcapture.com')->send(new ContactMail($validated));

        return redirect()
            ->route('new-contact')
            ->with('success', 'Thank you! Your message has been sent. We\'ll be in touch shortly.');
    }
}
