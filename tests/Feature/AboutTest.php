<?php

test('about page renders operator info and developer message in japanese and english', function () {
    $this->withSession(['applocale' => 'ja'])
        ->get(route('about'))
        ->assertOk()
        ->assertSee('運営者情報')
        ->assertSee('Shiro Brave')
        ->assertSee('開発者メッセージ')
        ->assertSee('"@type": "AboutPage"', false);

    $this->withSession(['applocale' => 'en'])
        ->get(route('about'))
        ->assertOk()
        ->assertSee('About VideoReviewSpace')
        ->assertSee('Message from the Developer');

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('about'));
});
