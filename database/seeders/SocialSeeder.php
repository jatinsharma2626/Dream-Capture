<?php

namespace Database\Seeders;

use App\Models\cms\Social;
use Illuminate\Database\Seeder;

class SocialSeeder extends Seeder
{
    public function run(): void
    {
        $socials = [
            ['name' => 'twitter', 'url' => '#'],
            ['name' => 'dribbble', 'url' => '#'],
            ['name' => 'instagram', 'url' => '#'],
            ['name' => 'linkedin', 'url' => '#'],
        ];

        foreach ($socials as $social) {
            Social::updateOrCreate(
                ['name' => $social['name']],
                ['url' => $social['url']]
            );
        }
    }
}
