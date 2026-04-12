<?php

namespace Database\Seeders;

use App\Models\cms\Social;
use App\Models\cms\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $socialIds = Social::query()
            ->get()
            ->mapWithKeys(function (Social $social) {
                return [strtolower($social->name) => $social->id];
            });

        $teams = [
            ['name' => 'Liam Carter', 'role' => 'Creative Director', 'photo' => 'team-card__photo--1'],
            ['name' => 'Noah Reed', 'role' => 'Senior Videographer', 'photo' => 'team-card__photo--2'],
            ['name' => 'Ethan Brooks', 'role' => 'Post-Production Lead', 'photo' => 'team-card__photo--3'],
            ['name' => 'Ryan Cole', 'role' => 'Visual Effects Artist', 'photo' => 'team-card__photo--4'],
        ];

        foreach ($teams as $teamData) {
            $team = Team::updateOrCreate(
                ['name' => $teamData['name']],
                [
                    'role' => $teamData['role'],
                    'photo' => $teamData['photo'],
                ]
            );

            $syncData = [];

            foreach (['twitter', 'dribbble', 'instagram', 'linkedin'] as $socialName) {
                if (!isset($socialIds[$socialName])) {
                    continue;
                }

                $syncData[$socialIds[$socialName]] = ['url' => '#'];
            }

            $team->socials()->sync($syncData);
        }
    }
}
