<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ServicesController extends Controller
{
    public function index()
    {
        $hero = [
            'heading'  => 'What We Offer',
            'subtitle' => 'Delivering expert video production services that elevate brands and bring stories to life.',
        ];

        $services = [
            [
                'number'      => '01',
                'title'       => 'Video Production',
                'description' => 'We handle every stage from concept to filming, creating visuals that capture emotion and inspire audiences. From pre-production planning to on-location shooting, our team ensures every frame is crafted with purpose and precision.',
                'tags'        => ['Commercials', 'Brand Films', 'Product Videos', 'Corporate Shoots', 'Event Coverage'],
                'image_url'   => '',
                'reverse'     => false,
            ],
            [
                'number'      => '02',
                'title'       => 'Creative Direction',
                'description' => 'Strategic creative vision that transforms your brand story into compelling visual narratives. We develop the concept, script, and visual language that makes your campaign stand out and resonate deeply with your audience.',
                'tags'        => ['Concept Development', 'Scriptwriting', 'Storyboarding', 'Art Direction', 'Campaign Planning'],
                'image_url'   => '',
                'reverse'     => true,
            ],
            [
                'number'      => '03',
                'title'       => 'Post-Production & Editing',
                'description' => 'We refine your footage with expert editing, sound design, and color grading for cinematic perfection. Our post-production team transforms raw footage into a polished final product that exceeds expectations.',
                'tags'        => ['Video Editing', 'Color Grading', 'Motion Graphics', 'Sound Design', 'Visual Effects'],
                'image_url'   => '',
                'reverse'     => false,
            ],
            [
                'number'      => '04',
                'title'       => 'Brand Identity & Strategy',
                'description' => 'We craft comprehensive visual identities and strategic frameworks that position your brand with confidence. From logo design to full brand guidelines, we ensure consistency across every touchpoint.',
                'tags'        => ['Brand Identity', 'Visual Strategy', 'Style Guides', 'Logo Design', 'Brand Consulting'],
                'image_url'   => '',
                'reverse'     => true,
            ],
        ];

        $processIntro = 'A proven, streamlined workflow that delivers results on time and on budget, every time.';

        $processSteps = [
            ['number' => 'Step 01', 'title' => 'Discovery',       'desc' => 'We start by understanding your brand, goals, target audience, and vision through in-depth consultation sessions.'],
            ['number' => 'Step 02', 'title' => 'Pre-Production',  'desc' => 'Concept development, scripting, storyboarding, location scouting, and crew scheduling before a single camera rolls.'],
            ['number' => 'Step 03', 'title' => 'Production',      'desc' => 'On-location filming with professional equipment, expert crew, and tight direction to capture every perfect frame.'],
            ['number' => 'Step 04', 'title' => 'Post & Delivery', 'desc' => 'Expert editing, color grading, sound design, and revisions until the final product meets the highest standard.'],
        ];

        $stats = [
            ['value' => '250', 'suffix' => '+', 'label' => 'Projects Completed'],
            ['value' => '98',  'suffix' => '%', 'label' => 'Client Satisfaction Rate'],
            ['value' => '12',  'suffix' => '+', 'label' => 'Years of Experience'],
            ['value' => '40',  'suffix' => '+', 'label' => 'Industry Awards'],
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

        return view('web.new-services', compact(
            'hero', 'services', 'processIntro', 'processSteps',
            'stats', 'cta', 'socials'
        ));
    }
}
