<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $hero = [
            'heading'  => "Let's Connect",
            'subtitle' => 'Connect with our team for collaborations, inquiries, and creative opportunities.',
        ];

        $serviceOptions = [
            'Video Production',
            'Creative Direction',
            'Post-Production & Editing',
            'Brand Identity & Strategy',
            'Other',
        ];

        $contactDetails = [
            ['icon' => 'phone',    'value' => '+1 (310) 458-9274'],
            ['icon' => 'email',    'value' => 'name@email.com'],
            ['icon' => 'location', 'value' => 'Los Angeles, CA'],
        ];

        $infoSocials = [
            ['name' => 'Dribbble',  'url' => '#'],
            ['name' => 'Twitter-X', 'url' => '#'],
            ['name' => 'LinkedIn',  'url' => '#'],
        ];

        $faqIntro = 'Find clear answers to common questions about our services, process, and how we bring your ideas to life.';

        $faqs = [
            ['question' => 'How long does a typical video project take?',  'answer' => 'Most projects are completed within two to three weeks, depending on complexity and client feedback timelines.'],
            ['question' => 'Do you handle both filming and editing?',       'answer' => 'Yes, we offer end-to-end production services including pre-production planning, on-location filming, and full post-production editing.'],
            ['question' => 'Can I request revisions after delivery?',       'answer' => 'Absolutely. We include revision rounds in all our packages. Additional rounds can be arranged at a standard rate.'],
            ['question' => 'What industries do you work with?',            'answer' => 'We work across fashion, automotive, food & beverage, technology, real estate, and live events.'],
            ['question' => 'Do you provide custom pricing options?',       'answer' => 'Yes, we tailor our pricing to the specific scope and needs of each project. Contact us for a custom quote.'],
            ['question' => 'How can I get started with Dream Capture?',   'answer' => "Simply reach out via the form above. We'll schedule a discovery call to discuss your project goals and timeline."],
        ];

        $socials = [
            ['name' => 'Facebook',  'url' => '#'],
            ['name' => 'Instagram', 'url' => '#'],
            ['name' => 'X-Twitter', 'url' => '#'],
            ['name' => 'Dribbble',  'url' => '#'],
            ['name' => 'Youtube',   'url' => '#'],
        ];

        return view('web.new-contact', compact(
            'hero', 'serviceOptions', 'contactDetails',
            'infoSocials', 'faqIntro', 'faqs', 'socials'
        ));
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
