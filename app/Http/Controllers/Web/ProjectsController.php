<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ProjectsController extends Controller
{
    public function index()
    {
        $hero = [
            'heading'  => 'Selected Work',
            'subtitle' => 'A curated showcase of brand films, commercial campaigns, and visual stories shaped with Dream Capture craft.',
        ];

        $featuredProject = [
            'title'       => 'Lumen Brew Launch Film',
            'description' => 'A cinematic launch campaign blending product storytelling, tactile visuals, and atmospheric motion to position Lumen Brew as a premium lifestyle brand.',
            'category'    => 'Brand Film',
            'year'        => '2025',
            'duration'    => '02:40',
            'slug'        => 'lumen-brew',
        ];

        $categories = [
            'All Projects',
            'Brand Film',
            'Commercial',
            'Creative Direction',
            'Post Production',
        ];

        $projects = [
            [
                'title'       => 'Lumen Brew',
                'category'    => 'Brand Film',
                'year'        => '2025',
                'description' => 'A premium launch piece built around tactile macro detail and mood-rich storytelling.',
                'slug'        => 'lumen-brew',
                'has_image'   => true,
            ],
            [
                'title'       => 'Pulse Drive',
                'category'    => 'Commercial',
                'year'        => '2025',
                'description' => 'High-energy motion language for an automotive performance campaign.',
                'slug'        => 'pulse-drive',
                'has_image'   => true,
            ],
            [
                'title'       => 'Echo Frames',
                'category'    => 'Creative Direction',
                'year'        => '2024',
                'description' => 'A concept-led identity system translated into still and motion assets.',
                'slug'        => 'echo-frames',
                'has_image'   => true,
            ],
            [
                'title'       => 'Neon Drift',
                'category'    => 'Post Production',
                'year'        => '2025',
                'description' => 'Editorial finishing, color sculpting, and kinetic pacing for a nightlife piece.',
                'slug'        => 'neon-drift',
                'has_image'   => true,
            ],
            [
                'title'       => 'Arc Studio',
                'category'    => 'Brand Film',
                'year'        => '2025',
                'description' => 'Architectural storytelling focused on space, light, and material elegance.',
                'slug'        => 'arc-studio',
                'has_image'   => true,
            ],
            [
                'title'       => 'Vega Motion',
                'category'    => 'Commercial',
                'year'        => '2024',
                'description' => 'A campaign designed to feel fast, polished, and unmistakably premium.',
                'slug'        => 'vega-motion',
                'has_image'   => true,
            ],
            [
                'title'       => 'Auralis',
                'category'    => 'Creative Direction',
                'year'        => '2025',
                'description' => 'Visual worldbuilding for a modern luxury brand across digital touchpoints.',
                'slug'        => 'auralis',
                'has_image'   => true,
            ],
            [
                'title'       => 'Terra Glow',
                'category'    => 'Post Production',
                'year'        => '2024',
                'description' => 'A finish-focused beauty campaign with refined color and clean motion.',
                'slug'        => 'terra-glow',
                'has_image'   => true,
            ],
        ];

        $metrics = [
            ['value' => '250', 'suffix' => '+', 'label' => 'Projects Delivered'],
            ['value' => '18',  'suffix' => '+', 'label' => 'Industries Served'],
            ['value' => '98',  'suffix' => '%', 'label' => 'Client Satisfaction'],
        ];

        $process = [
            [
                'number' => '01',
                'title'  => 'Creative Discovery',
                'desc'   => 'We define the visual territory, campaign intent, and emotional tone before production begins.',
            ],
            [
                'number' => '02',
                'title'  => 'Production Precision',
                'desc'   => 'Every frame is captured with clear art direction, disciplined execution, and cinematic control.',
            ],
            [
                'number' => '03',
                'title'  => 'Polished Delivery',
                'desc'   => 'Editing, grade, and motion finishing bring the final story to life with premium consistency.',
            ],
        ];

        $cta = [
            'label'   => 'Start A Project',
            'heading' => 'Have a campaign, product, or story in mind? Let Dream Capture turn it into a standout visual experience.',
        ];

        return view('web.new-projects', compact(
            'hero',
            'featuredProject',
            'categories',
            'projects',
            'metrics',
            'process',
            'cta'
        ));
    }

    public function show(string $slug)
    {
        return redirect()->route('new-projects');
    }
}
