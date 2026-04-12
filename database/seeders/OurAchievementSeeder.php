<?php

namespace Database\Seeders;

use App\Models\cms\OurAchievement;
use Illuminate\Database\Seeder;

class OurAchievementSeeder extends Seeder
{
    public function run(): void
    {
        $ourAchievements = [
            [
                'name' => 'Best Creative Video Agency',
                'description' => 'Recognized for producing visually stunning, story-driven videos that inspire audiences and set new creative standards in modern cinematic production.',
                'year' => '2025',
            ],
            [
                'name' => 'Excellence in Cinematic Production',
                'description' => 'Awarded for exceptional craftsmanship, direction, and storytelling that blend creativity and precision to deliver unforgettable cinematic brand experiences.',
                'year' => '2024',
            ],
            [
                'name' => 'Innovation in Visual Storytelling',
                'description' => 'Honored for redefining visual storytelling through innovative ideas, artistic direction, and emotional depth that connect audiences with every frame.',
                'year' => '2023',
            ],
            [
                'name' => 'Outstanding Brand Film Award',
                'description' => 'Celebrated for creating meaningful brand films that combine authenticity, creativity, and emotion to elevate brand presence and audience connection.',
                'year' => '2022',
            ],
            [
                'name' => 'Best Editing & Post-Production',
                'description' => 'Recognized for seamless editing, cinematic transitions, and precise post-production work that consistently elevates the quality of every project.',
                'year' => '2021',
            ],
        ];

        foreach ($ourAchievements as $ourAchievement) {
            OurAchievement::updateOrCreate(
                ['name' => $ourAchievement['name']],
                [
                    'description' => $ourAchievement['description'],
                    'year' => $ourAchievement['year'],
                ]
            );
        }
    }
}
