<?php

use Stevebauman\Location\Facades\Location;
use Stevebauman\Location\Position;

test('locale switch routes redirect to home and persist session locale', function () {
    $this->get('/changeToEN')
        ->assertRedirect(route('home'))
        ->assertSessionHas('applocale', 'en');

    $this->get('/changeToJA')
        ->assertRedirect(route('home'))
        ->assertSessionHas('applocale', 'ja');
});

test('setlocale caches detected locale in session instead of repeating geoip lookup', function () {
    $position = new Position();
    $position->countryName = 'United States';

    Location::shouldReceive('get')
        ->once()
        ->andReturn($position);

    $this->get('/')->assertOk()->assertSessionHas('applocale', 'en');
    $this->get('/')->assertOk();
});
