<?php

use App\Livewire\Settings\Profile;
use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('profile page is displayed', function () {
    $this->actingAs($user = User::factory()->create());

    $this->get('/settings/profile')
        ->assertOk()
        ->assertSee('担当（役割）')
        ->assertDontSee('担当パート');
});

test('profile information can be updated without changing email', function () {
    $user = User::factory()->create([
        'email' => 'original@example.com',
    ]);

    $this->actingAs($user);

    $response = Livewire::test(Profile::class)
        ->set('name', 'Test User')
        ->set('part', '動画編集')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->name)->toEqual('Test User');
    expect($user->part)->toEqual('動画編集');
    expect($user->email)->toEqual('original@example.com');
    expect($user->email_verified_at)->not->toBeNull();
});

test('email cannot be modified through profile settings', function () {
    $user = User::factory()->create([
        'email' => 'locked@example.com',
    ]);

    $this->actingAs($user);

    expect(fn () => Livewire::test(Profile::class)
        ->set('email', 'hacked@example.com'))
        ->toThrow(\Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException::class);

    expect($user->refresh()->email)->toEqual('locked@example.com');
});

test('email verification status is unchanged when profile is updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test(Profile::class)
        ->set('name', 'Test User')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('settings.delete-user-form')
        ->set('password', 'password')
        ->call('deleteUser');

    $response
        ->assertHasNoErrors()
        ->assertRedirect('/');

    expect($user->fresh())->toBeNull();
    expect(auth()->check())->toBeFalse();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('settings.delete-user-form')
        ->set('password', 'wrong-password')
        ->call('deleteUser');

    $response->assertHasErrors(['password']);

    expect($user->fresh())->not->toBeNull();
});

test('deleting user account cleans up stored demo audio files', function () {
    Storage::fake('local');

    $user = User::factory()->create();
    $other = User::factory()->create();

    $ownedSong = Song::create(['song_name' => 'Owned', 'user_id' => $user->id, 'group_type' => 1]);
    $otherSong = Song::create(['song_name' => 'Other', 'user_id' => $other->id, 'group_type' => 1]);

    Storage::disk('local')->put("demos/{$ownedSong->id}/owned.mp3", 'bytes');
    Storage::disk('local')->put("demos/{$otherSong->id}/contrib.mp3", 'bytes');
    Storage::disk('local')->put("demos/{$otherSong->id}/keep.mp3", 'bytes');

    Demo::create(['demo_name' => 'Owned Demo', 'song_id' => $ownedSong->id, 'user_id' => $user->id, 'file_name' => "demos/{$ownedSong->id}/owned.mp3"]);
    Demo::create(['demo_name' => 'Contrib Demo', 'song_id' => $otherSong->id, 'user_id' => $user->id, 'file_name' => "demos/{$otherSong->id}/contrib.mp3"]);
    Demo::create(['demo_name' => 'Keep Demo', 'song_id' => $otherSong->id, 'user_id' => $other->id, 'file_name' => "demos/{$otherSong->id}/keep.mp3"]);

    $this->actingAs($user);

    Livewire::test('settings.delete-user-form')
        ->set('password', 'password')
        ->call('deleteUser')
        ->assertHasNoErrors()
        ->assertRedirect('/');

    Storage::disk('local')->assertMissing("demos/{$ownedSong->id}/owned.mp3");
    Storage::disk('local')->assertMissing("demos/{$otherSong->id}/contrib.mp3");
    Storage::disk('local')->assertExists("demos/{$otherSong->id}/keep.mp3");
});

test('passwordless google user does not see password menu or account deletion in settings', function () {
    $googleUser = User::factory()->create([
        'password' => null,
        'google_id' => 'google-oauth-only',
        'tnsConsented' => true,
    ]);

    $this->actingAs($googleUser)
        ->get('/settings/profile')
        ->assertOk()
        ->assertDontSee(route('settings.password', absolute: false), false)
        ->assertDontSee('アカウント削除');

    $passwordUser = User::factory()->create([
        'tnsConsented' => true,
    ]);

    $this->actingAs($passwordUser)
        ->get('/settings/profile')
        ->assertOk()
        ->assertSee(route('settings.password', absolute: false), false)
        ->assertSee('アカウント削除');

    Livewire::actingAs($googleUser)
        ->test('settings.delete-user-form')
        ->call('deleteUser')
        ->assertForbidden();
});