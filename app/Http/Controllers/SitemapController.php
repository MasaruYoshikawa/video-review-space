<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(BlogController $blogController): Response
    {
        $posts = $blogController->getAllPosts();
        $latestPostDate = $posts[0]['updated'] ?? '2026-12-29';

        $staticPages = [
            [
                'loc' => route('home'),
                'lastmod' => '2026-12-29',
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('blog.index'),
                'lastmod' => $latestPostDate,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('instruction'),
                'lastmod' => '2026-12-29',
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('about'),
                'lastmod' => '2026-12-31',
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'loc' => route('inquiryNoAuth'),
                'lastmod' => '2026-12-29',
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'loc' => route('tns.show'),
                'lastmod' => '2026-12-29',
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'loc' => route('privacypolicy'),
                'lastmod' => '2026-12-29',
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];

        $xml = view('sitemap', compact('staticPages', 'posts'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
