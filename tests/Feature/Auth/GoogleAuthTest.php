<?php

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('new google user is created, verified, and redirected to terms of service', function () {
    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getId')->andReturn('google-123');
    $socialiteUser->shouldReceive('getName')->andReturn('Google User');
    $socialiteUser->shouldReceive('getEmail')->andReturn('google@example.com');

    Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
    Socialite::shouldReceive('user')->andReturn($socialiteUser);

    $this->get('/auth/google/callback')
        ->assertRedirect(route('tns.index'));

    $user = User::where('email', 'google@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->google_id)->toBe('google-123');
    expect($user->email_verified_at)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

test('existing email user can sign in with google and link google_id', function () {
    $existing = User::factory()->create([
        'email' => 'existing@example.com',
        'google_id' => null,
        'tnsConsented' => true,
    ]);

    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getId')->andReturn('google-456');
    $socialiteUser->shouldReceive('getName')->andReturn('Existing User');
    $socialiteUser->shouldReceive('getEmail')->andReturn('existing@example.com');

    Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
    Socialite::shouldReceive('user')->andReturn($socialiteUser);

    $this->get('/auth/google/callback')
        ->assertRedirect(route('dashboard'));

    expect($existing->fresh()->google_id)->toBe('google-456');
    $this->assertAuthenticatedAs($existing);
});

test('google oauth failure is logged and redirects to login with status', function () {
    Log::spy();

    Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
    Socialite::shouldReceive('user')->andThrow(new RuntimeException('OAuth failed'));

    $this->get('/auth/google/callback')
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');

    Log::shouldHaveReceived('error')->once();
    $this->assertGuest();
});
