<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    public function index()
    {
        $hero = [
            'heading'  => 'Latest News',
            'subtitle' => 'Explore creative insights, production tips, and behind-the-scenes stories from Dream Capture.',
        ];

        $featuredPost = [
            'title'     => 'How visual storytelling transforms brands through creative direction',
            'desc'      => 'Explore how visual storytelling and creative direction combine to create brand experiences that captivate audiences and inspire emotion.',
            'category'  => 'Creative Direction',
            'date'      => 'Nov 4, 2025',
            'read_time' => '6 min read',
            'slug'      => 'how-visual-storytelling-transforms-brands-through-creative-direction',
            'image_url' => '',
        ];

        $categories = [
            'All Articles',
            'Video Production',
            'Creative Direction',
            'Post-Production & Editing',
        ];

        $posts = [
            [
                'title'     => 'Why cinematic storytelling matters in modern video production',
                'category'  => 'Video Production',
                'date'      => 'Nov 4, 2025',
                'read_time' => '4 min read',
                'slug'      => 'why-cinematic-storytelling-matters-in-modern-video-production',
                'has_image' => false,
                'image_url' => '',
            ],
            [
                'title'     => 'How creative direction defines the success of visual campaigns',
                'category'  => 'Creative Direction',
                'date'      => 'Nov 4, 2025',
                'read_time' => '5 min read',
                'slug'      => 'how-creative-direction-defines-the-success-of-visual-campaigns',
                'has_image' => false,
                'image_url' => '',
            ],
            [
                'title'     => 'Why post-production shapes the emotional impact of storytelling',
                'category'  => 'Post-Production & Editing',
                'date'      => 'Nov 4, 2025',
                'read_time' => '7 min read',
                'slug'      => 'why-post-production-shapes-the-emotional-impact-of-storytelling',
                'has_image' => true,
                'image_url' => '',
            ],
            [
                'title'     => 'How visual storytelling transforms brands through creative direction',
                'category'  => 'Creative Direction',
                'date'      => 'Nov 4, 2025',
                'read_time' => '6 min read',
                'slug'      => 'how-visual-storytelling-transforms-brands-through-creative-direction',
                'has_image' => true,
                'image_url' => '',
            ],
            [
                'title'     => 'How storytelling enhances emotional depth in brand videos',
                'category'  => 'Video Production',
                'date'      => 'Oct 20, 2025',
                'read_time' => '5 min read',
                'slug'      => 'how-storytelling-enhances-emotional-depth-in-brand-videos',
                'has_image' => true,
                'image_url' => '',
            ],
            [
                'title'     => 'The role of color grading in cinematic video production',
                'category'  => 'Post-Production & Editing',
                'date'      => 'Oct 14, 2025',
                'read_time' => '4 min read',
                'slug'      => 'the-role-of-color-grading-in-cinematic-video-production',
                'has_image' => true,
                'image_url' => '',
            ],
        ];

        $newsletter = [
            'heading' => 'Get creative insights delivered to your inbox',
        ];

        $socials = [
            ['name' => 'Facebook',  'url' => '#'],
            ['name' => 'Instagram', 'url' => '#'],
            ['name' => 'X-Twitter', 'url' => '#'],
            ['name' => 'Dribbble',  'url' => '#'],
            ['name' => 'Youtube',   'url' => '#'],
        ];

        return view('web.new-blog', compact(
            'hero', 'featuredPost', 'categories', 'posts',
            'newsletter', 'socials'
        ));
    }
}
