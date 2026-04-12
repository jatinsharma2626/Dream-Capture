<?php

namespace Database\Seeders;

use App\Models\cms\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Video Production',
            'Creative Direction',
            'Post-Production & Editing',
        ];

        foreach ($categories as $name) {
            BlogCategory::updateOrCreate(
                ['name' => $name],
                ['url' => Str::slug($name)]
            );
        }
    }
}
