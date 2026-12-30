<?php

test('blog index lists markdown posts sorted by date', function () {
    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee('ブログ・お役立ち記事')
        ->assertSee('【2026年最新】動画編集の共有・レビューツールおすすめ5選！')
        ->assertSee(route('blog.show', ['slug' => 'compare-video-review-tools']));
});

test('blog show renders markdown post with seo metadata and json-ld schema', function () {
    $this->get(route('blog.show', ['slug' => 'compare-video-review-tools']))
        ->assertOk()
        ->assertSee('【2026年最新】動画編集の共有・レビューツールおすすめ5選！')
        ->assertSee('property="og:type" content="article"', false)
        ->assertSee('"@type": "Article"', false)
        ->assertSee('"@type": "BreadcrumbList"', false)
        ->assertSee('無料で使ってみる');
});

test('blog show returns 404 for missing or invalid slugs', function () {
    $this->get('/blog/non-existent-post')->assertNotFound();
    $this->get('/blog/..%2F..%2F.env')->assertNotFound();
});

test('dynamic sitemap includes homepage, blog index, guide, and blog posts', function () {
    $response = $this->get(route('sitemap'));

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('application/xml');

    $xml = $response->getContent();
    expect($xml)->toContain(route('home'));
    expect($xml)->toContain(route('blog.index'));
    expect($xml)->toContain(route('instruction'));
    expect($xml)->toContain(route('blog.show', ['slug' => 'compare-video-review-tools']));
    expect($xml)->toContain('<lastmod>2026-12-30</lastmod>');
});
