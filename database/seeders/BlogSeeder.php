<?php

namespace Database\Seeders;

use App\Models\cms\Blog;
use App\Models\cms\BlogCategory;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'How visual storytelling transforms brands through creative direction',
                'category' => 'Creative Direction',
                'date' => '2025-11-04',
                'url' => 'how-visual-storytelling-transforms-brands-through-creative-direction',
                'image' => '',
                'image_alt' => 'Creative direction article cover image',
                'description' => 'Explore how visual storytelling and creative direction combine to create brand experiences that captivate audiences and inspire emotion.',
            ],
            [
                'title' => 'Why cinematic storytelling matters in modern video production',
                'category' => 'Video Production',
                'date' => '2025-11-04',
                'url' => 'why-cinematic-storytelling-matters-in-modern-video-production',
                'image' => '',
                'image_alt' => 'Video production article cover image',
                'description' => 'Discover why cinematic storytelling remains one of the strongest tools for creating memorable, emotionally resonant brand videos in a competitive digital landscape.',
            ],
            [
                'title' => 'How creative direction defines the success of visual campaigns',
                'category' => 'Creative Direction',
                'date' => '2025-11-04',
                'url' => 'how-creative-direction-defines-the-success-of-visual-campaigns',
                'image' => '',
                'image_alt' => 'Creative campaign planning article cover image',
                'description' => 'Strong creative direction shapes every visual decision, helping campaigns feel intentional, distinctive, and aligned with the story a brand wants to tell.',
            ],
            [
                'title' => 'Why post-production shapes the emotional impact of storytelling',
                'category' => 'Post-Production & Editing',
                'date' => '2025-11-04',
                'url' => 'why-post-production-shapes-the-emotional-impact-of-storytelling',
                'image' => '',
                'image_alt' => 'Post-production storytelling article cover image',
                'description' => 'Editing, pacing, color, and sound all influence how an audience feels, making post-production one of the most powerful stages in modern visual storytelling.',
            ],
            [
                'title' => 'How storytelling enhances emotional depth in brand videos',
                'category' => 'Video Production',
                'date' => '2025-10-20',
                'url' => 'how-storytelling-enhances-emotional-depth-in-brand-videos',
                'image' => '',
                'image_alt' => 'Brand video storytelling article cover image',
                'description' => 'Great brand videos do more than explain a product. They create emotional depth through characters, rhythm, and narrative choices that stay with the viewer.',
            ],
            [
                'title' => 'The role of color grading in cinematic video production',
                'category' => 'Post-Production & Editing',
                'date' => '2025-10-14',
                'url' => 'the-role-of-color-grading-in-cinematic-video-production',
                'image' => '',
                'image_alt' => 'Color grading article cover image',
                'description' => 'Color grading helps define mood, tone, and visual identity, turning footage into a polished cinematic experience that feels cohesive and emotionally intentional.',
            ],
        ];

        foreach ($blogs as $blogData) {
            $category = BlogCategory::query()->where('name', $blogData['category'])->first();

            Blog::updateOrCreate(
                ['url' => $blogData['url']],
                [
                    'title' => $blogData['title'],
                    'category_id' => $category?->id,
                    'date' => $blogData['date'],
                    'description' => $blogData['description'],
                    'image' => $blogData['image'],
                    'image_alt' => $blogData['image_alt'],
                    'is_active' => true,
                ]
            );
        }
    }
}
