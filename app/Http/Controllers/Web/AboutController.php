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

        return view('web.about', compact('aboutPage', 'team', 'ourAchievements', 'socials'
        ));
    }
}
