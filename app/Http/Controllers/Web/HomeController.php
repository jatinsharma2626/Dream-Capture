<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $hero = [
            'heading' => 'Create cinematic visuals that captivate every audience',
        ];

        $intro = [
            'heading' => 'We craft cinematic visuals that inspire audiences, elevate storytelling, and empower brands to create meaningful, lasting impressions through seamless video production experiences.',
        ];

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

        $featuredWork = [
            'description' => 'Discover our finest projects showcasing creativity, storytelling, and cinematic excellence.',
        ];

        $projects = [
            ['title' => 'Lumen Brew',  'category' => 'Video Production',  'date' => 'Nov 4, 2025',  'slug' => 'lumen-brew'],
            ['title' => 'Pulse Drive', 'category' => 'Creative Direction', 'date' => 'Apr 10, 2025', 'slug' => 'pulse-drive'],
            ['title' => 'Echo Frames', 'category' => 'Video Production',  'date' => 'Aug 4, 2024',  'slug' => 'echo-frames'],
            ['title' => 'Neon Drift',  'category' => 'Post Production',   'date' => 'Jan 18, 2025', 'slug' => 'neon-drift'],
            ['title' => 'Arc Studio',  'category' => 'Brand Films',       'date' => 'Mar 2, 2025',  'slug' => 'arc-studio'],
            ['title' => 'Vega Motion', 'category' => 'Commercials',       'date' => 'Dec 10, 2024', 'slug' => 'vega-motion'],
        ];

        $agency = [
            'brand'   => 'Dream Capture',
            'heading' => "We're a creative video agency turning ideas into cinematic stories that inspire, engage, & elevate brands.",
        ];

        $servicesIntro = 'We create impactful videos that inspire audiences, tell stories, and elevate your brand.';

        $services = [
            [
                'title'       => 'Video Production',
                'description' => 'We handle every stage from concept to filming, creating visuals that capture emotion and inspire audiences.',
                'tags'        => ['Commercials', 'Brand Films', 'Product Videos', 'Corporate Shoots', 'Event Coverage'],
                'image_url'   => '',
                'reverse'     => false,
            ],
            [
                'title'       => 'Creative Direction',
                'description' => 'Strategic creative vision that brings your brand story to life through compelling narrative and visual identity.',
                'tags'        => ['Art Direction', 'Concept Development', 'Visual Strategy', 'Brand Identity'],
                'image_url'   => '',
                'reverse'     => true,
            ],
            [
                'title'       => 'Post Production',
                'description' => 'Expert editing, color grading, and motion graphics that transform raw footage into cinematic masterpieces.',
                'tags'        => ['Editing', 'Color Grading', 'Motion Graphics', 'Sound Design', 'VFX'],
                'image_url'   => '',
                'reverse'     => false,
            ],
        ];

        $whyUs = [
            'description'  => 'We combine creativity, strategy, and expertise to deliver videos that truly inspire audiences.',
            'feature1'     => 'Fast Turnaround & On-Time Delivery',
            'brand'        => 'Dream Capture',
            'quote'        => "At Dream Capture, our goal is simple — to turn ideas into visuals that move people. Every project is a chance to tell a story worth remembering.",
            'quote_author' => 'Dylan Cross',
            'quote_title'  => 'CEO & Co-Founder',
        ];

        $testimonialsIntro = 'Hear from our amazing clients who trusted us to bring their creative visions to life.';

        $testimonials = [
            [
                'metric'       => '7x',
                'metric_label' => 'Faster Delivery',
                'quote'        => '"Dream Capture turned our concept into a cinematic masterpiece. Their team\'s creativity, precision, and speed truly exceeded our expectations from start to finish."',
                'name'         => 'Olivia Bennett',
                'role'         => 'Marketing Director',
                'photo_class'  => 'testimonial-card__photo--1',
            ],
            [
                'metric'       => '98%',
                'metric_label' => 'Client Satisfaction',
                'quote'        => '"Working with Dream Capture was a game-changer. The quality of their work and their ability to understand our brand story made everything seamless and impactful."',
                'name'         => 'James Thornton',
                'role'         => 'Brand Strategist',
                'photo_class'  => 'testimonial-card__photo--2',
            ],
            [
                'metric'       => '3x',
                'metric_label' => 'Audience Engagement',
                'quote'        => '"The video they produced for us went viral. Dream Capture brought our vision to life in ways we never imagined possible. Absolute professionals."',
                'name'         => 'Sara Kimura',
                'role'         => 'Creative Director',
                'photo_class'  => 'testimonial-card__photo--3',
            ],
        ];

        $faqIntro = 'Find clear answers to common questions about our services, process, and how we bring your ideas to life.';

        $faqs = [
            ['question' => 'How long does a typical video project take?',  'answer' => 'Most projects are completed within two to three weeks, depending on complexity and client feedback timelines.'],
            ['question' => 'Do you handle both filming and editing?',       'answer' => 'Yes, we offer end-to-end production services including pre-production planning, on-location filming, and full post-production editing.'],
            ['question' => 'Can I request revisions after delivery?',       'answer' => 'Absolutely. We include revision rounds in all our packages. Additional rounds can be arranged at a standard rate.'],
            ['question' => 'What industries do you work with?',            'answer' => 'We work across fashion, automotive, food & beverage, technology, real estate, and live events.'],
            ['question' => 'Do you provide custom pricing options?',       'answer' => 'Yes, we tailor our pricing to the specific scope and needs of each project. Contact us for a custom quote.'],
            ['question' => 'How can I get started with Dream Capture?',   'answer' => "Simply reach out via our Contact page. We'll schedule a discovery call to discuss your project goals and timeline."],
        ];

        $cta = [
            'label'   => 'Lets Work Together',
            'heading' => "Ready to bring your vision to life? Let's create stunning visuals that captivate, inspire, and deliver results.",
        ];

        $socials = [
            ['name' => 'Facebook',  'url' => '#'],
            ['name' => 'Instagram', 'url' => '#'],
            ['name' => 'X-Twitter', 'url' => '#'],
            ['name' => 'Dribbble',  'url' => '#'],
            ['name' => 'Youtube',   'url' => '#'],
        ];

        return view('web.new-home', compact(
            'hero', 'intro', 'logos', 'featuredWork', 'projects',
            'agency', 'servicesIntro', 'services', 'whyUs',
            'testimonialsIntro', 'testimonials', 'faqIntro', 'faqs',
            'cta', 'socials'
        ));
    }
}
