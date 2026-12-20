<?php

use App\Models\Demo;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupUser;
use App\Models\Song;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('guests are redirected to the login page', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('authenticated users can visit the dashboard', function () {
    $this->actingAs($user = User::factory()->create());

    $this->get('/dashboard')->assertStatus(200);
});

test('dashboard shows latest demos for owned songs and active groups only', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $ownedSong = Song::create(['song_name' => 'My Song', 'user_id' => $user->id, 'group_type' => 1]);
    Demo::create(['demo_name' => 'Owned Demo', 'song_id' => $ownedSong->id, 'user_id' => $user->id]);

    $activeGroup = Group::create(['group_name' => 'Active Group', 'owner_user_id' => $other->id, 'group_type' => 1]);
    GroupUser::create(['group_id' => $activeGroup->id, 'user_id' => $user->id, 'tentative' => false]);
    $activeSong = Song::create(['song_name' => 'Active Song', 'user_id' => $other->id, 'group_type' => 1]);
    GroupSong::create(['group_id' => $activeGroup->id, 'song_id' => $activeSong->id]);
    Demo::create(['demo_name' => 'Active Group Demo', 'song_id' => $activeSong->id, 'user_id' => $other->id]);

    $tentativeGroup = Group::create(['group_name' => 'Tentative Group', 'owner_user_id' => $other->id, 'group_type' => 1]);
    GroupUser::create(['group_id' => $tentativeGroup->id, 'user_id' => $user->id, 'tentative' => true]);
    $tentativeSong = Song::create(['song_name' => 'Hidden Song', 'user_id' => $other->id, 'group_type' => 1]);
    GroupSong::create(['group_id' => $tentativeGroup->id, 'song_id' => $tentativeSong->id]);
    Demo::create(['demo_name' => 'Tentative Group Demo', 'song_id' => $tentativeSong->id, 'user_id' => $other->id]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Owned Demo')
        ->assertSee('Active Group Demo')
        ->assertDontSee('Tentative Group Demo');
});