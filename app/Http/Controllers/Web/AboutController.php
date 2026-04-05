<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function index()
    {
        $hero = [
            'heading'     => 'About us',
            'subtitle'    => "We're a creative video agency crafting stories that inspire, engage, & elevate brands globally.",
            'trust_label' => 'Trusted by industry leaders',
        ];

        $storyItems = [
            [
                'number'      => '001.',
                'title'       => 'Our Story',
                'description' => 'Dream Capture began with a simple yet powerful vision — to transform creative ideas into cinematic stories that inspire and connect people everywhere. From our humble beginnings as a small, passionate production team, we\'ve grown into a full-scale creative agency trusted by global brands. Today, we continue crafting visuals that spark emotion, build connection, and elevate every story we tell.',
            ],
            [
                'number'      => '002.',
                'title'       => 'Our Mission',
                'description' => 'Our mission is to deliver powerful, emotion-driven videos that deeply engage audiences, strengthen brands, and create lasting impressions. We believe every story deserves to be told with passion, precision, and creativity — transforming ideas into visuals that inspire, connect, and endure. At Dream Capture, we turn every client\'s vision into an unforgettable cinematic experience that truly stands out.',
            ],
        ];

        $teamIntro = 'Meet the talented creatives behind Dream Capture, dedicated to crafting exceptional visuals & bringing every story to life.';

        $team = [
            [
                'name'        => 'Liam Carter',
                'role'        => 'Creative Director',
                'photo_class' => 'team-card__photo--1',
                'socials'     => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
            ],
            [
                'name'        => 'Noah Reed',
                'role'        => 'Senior Videographer',
                'photo_class' => 'team-card__photo--2',
                'socials'     => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
            ],
            [
                'name'        => 'Ethan Brooks',
                'role'        => 'Post-Production Lead',
                'photo_class' => 'team-card__photo--3',
                'socials'     => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
            ],
            [
                'name'        => 'Ryan Cole',
                'role'        => 'Visual Effects Artist',
                'photo_class' => 'team-card__photo--4',
                'socials'     => ['twitter' => '#', 'dribbble' => '#', 'instagram' => '#', 'linkedin' => '#'],
            ],
        ];

        $awardsIntro = 'Proudly recognized for creativity, innovation, and excellence in delivering outstanding video experiences.';

        $awards = [
            ['name' => 'Best Creative Video Agency',         'description' => 'Recognized for producing visually stunning, story-driven videos that inspire audiences and set new creative standards in modern cinematic production.',          'year' => '2025'],
            ['name' => 'Excellence in Cinematic Production', 'description' => 'Awarded for exceptional craftsmanship, direction, and storytelling that blend creativity and precision to deliver unforgettable cinematic brand experiences.',    'year' => '2024'],
            ['name' => 'Innovation in Visual Storytelling',  'description' => 'Honored for redefining visual storytelling through innovative ideas, artistic direction, and emotional depth that connect audiences with every frame.',           'year' => '2023'],
            ['name' => 'Outstanding Brand Film Award',       'description' => 'Celebrated for creating meaningful brand films that combine authenticity, creativity, and emotion to elevate brand presence and audience connection.',             'year' => '2022'],
            ['name' => 'Best Editing & Post-Production',     'description' => 'Recognized for seamless editing, cinematic transitions, and precise post-production work that consistently elevates the quality of every project.',               'year' => '2021'],
        ];

        $socials = [
            ['name' => 'Facebook',  'url' => '#'],
            ['name' => 'Instagram', 'url' => '#'],
            ['name' => 'X-Twitter', 'url' => '#'],
            ['name' => 'Dribbble',  'url' => '#'],
            ['name' => 'Youtube',   'url' => '#'],
        ];

        return view('web.new-about', compact(
            'hero', 'storyItems', 'teamIntro', 'team',
            'awardsIntro', 'awards', 'socials'
        ));
    }
}
