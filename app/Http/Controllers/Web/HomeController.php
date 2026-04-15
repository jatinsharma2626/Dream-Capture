<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\Customer;
use App\Models\cms\Faq;
use App\Models\cms\Page;
use App\Models\cms\Project;
use App\Models\cms\Social;
use App\Models\cms\Service;
use App\Models\cms\Testimonial;
use Illuminate\Support\Str;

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
                    'image' => $project->image,
                    'image_alt' => $project->image_alt,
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
                    'image_url' => $this->resolveImageUrl($testimonial->image),
                    'image_alt' => $testimonial->image_alt,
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
            ->orderBy('id')
            ->get()
            ->map(function ($service) {
                return [
                    'title' => $service->title,
                    'description' => $service->description,
                    'tags' => $service->tags->pluck('tag')->toArray(),
                    'image_url' => $this->resolveImageUrl($service->image),
                    'reverse' => (bool) $service->reverse,
                ];
            })
            ->toArray();
        $logos = Customer::query()
            ->orderBy('id')
            ->take(8)
            ->get()
            ->map(function ($customer) {
                return [
                    'name' => $customer->name,
                    'image' => $customer->image,
                ];
            })
            ->toArray();
        $socials = Social::query()
            ->orderBy('id')
            ->get()
            ->map(function ($social) {
                return [
                    'name' => $social->name,
                    'url' => $social->url,
                ];
            })
            ->toArray();



        $whyUs = [
            'description'  => 'We combine creativity, strategy, and expertise to deliver videos that truly inspire audiences.',
            'feature1'     => 'Fast Turnaround & On-Time Delivery',
            'brand'        => 'Dream Capture',
            'quote'        => "At Dream Capture, our goal is simple — to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering.",
            'quote_author' => 'Dylan Cross',
            'quote_title'  => 'CEO & Co-Founder',
        ];

        return view('web.home', compact('projects', 'services', 'whyUs', 'testimonials', 'faqs', 'socials', 'homePage', 'logos'));
    }

    protected function resolveImageUrl(?string $image): ?string
    {
        if (blank($image)) {
            return null;
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        if (request()) {
            return request()->getSchemeAndHttpHost() . '/' . ltrim($image, '/');
        }

        return asset($image);
    }
}
