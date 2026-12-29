<?php

use Stevebauman\Location\Facades\Location;

test('locale switch routes redirect to home and persist session locale', function () {
    $this->get('/changeToEN')
        ->assertRedirect(route('home'))
        ->assertSessionHas('applocale', 'en');

    $this->get('/changeToJA')
        ->assertRedirect(route('home'))
        ->assertSessionHas('applocale', 'ja');

    $this->from(route('instruction'))
        ->get('/changeToEN?back=1')
        ->assertRedirect(route('instruction'))
        ->assertSessionHas('applocale', 'en');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('changeToEN'))
        ->assertSee(route('changeToJA'));
});

test('setlocale defaults to app locale without geoip lookup and respects session locale', function () {
    config()->set('app.locale', 'ja');

    Location::shouldReceive('get')->never();

    $this->get('/')
        ->assertOk()
        ->assertSee('<html lang="ja">', false);

    $this->withSession(['applocale' => 'en'])
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="en">', false);

    $this->withSession(['applocale' => 'fr'])
        ->get('/')
        ->assertOk()
        ->assertSee('<html lang="ja">', false);
});