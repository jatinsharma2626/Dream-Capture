<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Faq;
use App\Models\cms\Page;
use App\Models\cms\Project;
use App\Models\cms\Social;
use App\Models\cms\Service;
use App\Models\cms\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $homePage = Page::findByName('home');
        $projects = Project::query()
            ->latest('date')
            ->get()
            ->map(function ($project) {
                return [
                    'title' => $project->title,
                    'category' => $project->category,
                    'date' => $project->date?->format('M j, Y'),
                    'url' => $project->url,
                ];
            })
            ->toArray();
        $testimonials = Testimonial::query()
            ->latest()
            ->get()
            ->values()
            ->map(function ($testimonial, $index) {
                return [
                    'metric' => $testimonial->metric,
                    'metric_label' => $testimonial->metric_label,
                    'quote' => $testimonial->quote,
                    'name' => $testimonial->name,
                    'role' => $testimonial->role,
                    'photo_class' => 'testimonial-card__photo--' . ($index + 1),
                ];
            })
            ->toArray();
        $faqs = Faq::query()
            ->where('is_active', true)
            ->latest()
            ->get()
            ->map(function ($faq) {
                return [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ];
            })
            ->toArray();
        $services = Service::query()
            ->with('tags')
            ->latest()
            ->get()
            ->map(function ($service) {
                return [
                    'title' => $service->title,
                    'description' => $service->description,
                    'tags' => $service->tags->pluck('tag')->toArray(),
                    'image_url' => $service->image,
                    'reverse' => (bool) $service->reverse,
                ];
            })
            ->toArray();
        $socials = Social::query()
            ->latest()
            ->get()
            ->map(function ($social) {
                return [
                    'name' => $social->name,
                    'url' => $social->url,
                ];
            })
            ->toArray();



        $logos = [
            ['name' => 'Logoipsum Foundation'],
            ['name' => 'Logoipsum'],
            ['name' => 'Logoipsum'],
            ['name' => 'Logoipsum'],
            ['name' => 'Logoipsum'],
            ['name' => 'LOGOIPSUM'],
            ['name' => 'Logoipsum'],
            ['name' => 'Logoipsum'],
        ];


        $whyUs = [
            'description'  => 'We combine creativity, strategy, and expertise to deliver videos that truly inspire audiences.',
            'feature1'     => 'Fast Turnaround & On-Time Delivery',
            'brand'        => 'Dream Capture',
            'quote'        => "At Dream Capture, our goal is simple — to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering.",
            'quote_author' => 'Dylan Cross',
            'quote_title'  => 'CEO & Co-Founder',
        ];

        return view('web.home', compact('projects','services', 'whyUs','testimonials', 'faqs', 'socials', 'homePage'));
    }
}
