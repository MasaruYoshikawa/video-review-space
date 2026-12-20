<?php

use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Inquiry\Index as InquiryIndex;
use App\Livewire\Songs\Edit as SongsEdit;
use App\Mail\SendToGroup;
use App\Models\Demo;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupType;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('demo edit validates comments before saving', function () {
    $owner = User::factory()->create();
    $song = Song::create(['song_name' => 'Track', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create(['demo_name' => 'Take 1', 'song_id' => $song->id, 'user_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->set('form.comment', '')
        ->call('addComment')
        ->assertHasErrors(['form.comment']);
});

test('song edit addGroup validates selection and prevents duplicate group_song rows', function () {
    GroupType::create(['type_name' => 'Artist']);
    $owner = User::factory()->create();
    $song = Song::create(['song_name' => 'Track', 'user_id' => $owner->id, 'group_type' => 1]);
    $group = Group::create(['group_name' => 'Band', 'owner_user_id' => $owner->id, 'group_type' => 1]);

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('addGroup')
        ->assertHasErrors(['selectedGroupID']);

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->set('selectedGroupID', $group->id)
        ->call('addGroup')
        ->assertHasNoErrors();

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->set('selectedGroupID', $group->id)
        ->call('addGroup')
        ->assertHasNoErrors();

    expect(GroupSong::where('group_id', $group->id)->where('song_id', $song->id)->count())->toBe(1);
});

test('inquiry validates inputs, queues mail, and resets fields', function () {
    Mail::fake();

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(InquiryIndex::class)
        ->call('sendInquiry')
        ->assertHasErrors(['email', 'subject', 'body']);

    Livewire::actingAs($user)
        ->test(InquiryIndex::class)
        ->set('email', 'user@example.com')
        ->set('subject', 'Feedback')
        ->set('body', 'Great app!')
        ->call('sendInquiry')
        ->assertHasNoErrors()
        ->assertSet('email', '')
        ->assertSet('subject', '')
        ->assertSet('body', '');

    Mail::assertQueued(SendToGroup::class);
});

test('song ecd formats as yyyy/mm/dd in Japanese and dd/mm/yyyy otherwise and normalizes slashes on save', function () {
    $owner = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Date Format Song',
        'ecd' => '2026-12-25',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    expect($song->formattedEcd('ja'))->toBe('2026/12/25');
    expect($song->formattedEcd('en'))->toBe('25/12/2026');

    app()->setLocale('ja');
    $this->actingAs($owner)
        ->withSession(['applocale' => 'ja'])
        ->get(route('songs.index'))
        ->assertOk()
        ->assertSee('2026/12/25');

    $this->actingAs($owner)
        ->withSession(['applocale' => 'ja'])
        ->get(route('songs.edit', $song))
        ->assertOk()
        ->assertSee('placeholder="yyyy/mm/dd"', false);

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->set('form.ecd', '2027/01/05')
        ->call('save')
        ->assertHasNoErrors();

    expect($song->fresh()->ecd)->toBe('2027-01-05');

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->set('form.ecd', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($song->fresh()->ecd)->toBeNull();
});
