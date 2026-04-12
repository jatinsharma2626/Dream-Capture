<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\cms\OurAchievement;
use App\Models\cms\Page;
use App\Models\cms\Social;
use App\Models\cms\Team;

class AboutController extends Controller
{
    public function index()
    {

        $aboutPage = Page::findByName('About');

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

        $team = Team::with('socials')
            ->orderBy('id')
            ->get()
            ->map(function (Team $member) {
                return [
                    'name' => $member->name,
                    'role' => $member->role,
                    'photo' => $member->photo,
                    'socials' => $member->socials->map(function (Social $social) {
                        return [
                            'name' => strtolower($social->name),
                            'url' => $social->pivot?->url,
                        ];
                    })->filter(fn (array $social) => filled($social['url']))->values()->all(),
                ];
            })
            ->all();

        $awardsIntro = 'Proudly recognized for creativity, innovation, and excellence in delivering outstanding video experiences.';

        $ourAchievements = OurAchievement::query()
            ->orderByDesc('year')
            ->orderBy('id')
            ->get()
            ->map(function (OurAchievement $ourAchievement) {
                return [
                    'name' => $ourAchievement->name,
                    'description' => $ourAchievement->description,
                    'year' => $ourAchievement->year,
                ];
            })
            ->all();

        $socials = Social::orderBy('id')
            ->get(['name', 'url'])
            ->map(fn (Social $social) => [
                'name' => $social->name,
                'url' => $social->url,
            ])
            ->all();

        return view('web.about', compact('aboutPage',
            'hero', 'storyItems', 'teamIntro', 'team',
            'awardsIntro', 'ourAchievements', 'socials'
        ));
    }
}
