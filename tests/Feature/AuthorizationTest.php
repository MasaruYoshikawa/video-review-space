<?php

use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Demos\Create as DemosCreate;
use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Demos\Index as DemosIndex;
use App\Livewire\Groups\Edit as GroupsEdit;
use App\Livewire\Groups\Index as GroupsIndex;
use App\Livewire\Songs\Create as SongsCreate;
use App\Livewire\Songs\Edit as SongsEdit;
use App\Livewire\Songs\Index as SongsIndex;
use App\Mail\SendToGroup;
use App\Models\Comment;
use App\Models\Demo;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupType;
use App\Models\GroupUser;
use App\Models\Schedule;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('tentative group members cannot access group or song routes', function () {
    $owner = User::factory()->create();
    $invitee = User::factory()->create();

    GroupType::create(['type_name' => 'Artist']);
    GroupType::create(['type_name' => 'Listener']);

    $group = Group::create([
        'group_name' => 'Secret Band',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    GroupUser::create([
        'group_id' => $group->id,
        'user_id' => $invitee->id,
        'tentative' => true,
    ]);

    $song = Song::create([
        'song_name' => 'Secret Song',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    GroupSong::create([
        'group_id' => $group->id,
        'song_id' => $song->id,
    ]);

    $this->actingAs($invitee)
        ->get(route('groups.edit', $group))
        ->assertRedirect('/dashboard');

    $this->actingAs($invitee)
        ->get(route('songs.edit', $song))
        ->assertRedirect('/dashboard');
});

test('user cannot accept another users group invitation via joinGroup', function () {
    $owner = User::factory()->create();
    $invitee = User::factory()->create();
    $attacker = User::factory()->create();

    $group = Group::create([
        'group_name' => 'Invite Only',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    $pivot = GroupUser::create([
        'group_id' => $group->id,
        'user_id' => $invitee->id,
        'tentative' => true,
    ]);

    Livewire::actingAs($attacker)
        ->test(DashboardIndex::class)
        ->call('joinGroup', $group->id);

    expect((bool) $pivot->fresh()->tentative)->toBeTrue();

    Livewire::actingAs($invitee)
        ->test(DashboardIndex::class)
        ->call('joinGroup', $group->id);

    expect((bool) $pivot->fresh()->tentative)->toBeFalse();
});

test('unauthorized users cannot play, download, create, or delete others demos or songs', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $other = User::factory()->create();

    $song = Song::create([
        'song_name' => 'Private Track',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/test.mp3", 'audio-bytes');

    $demo = Demo::create([
        'demo_name' => 'Take 1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/test.mp3",
    ]);

    $this->actingAs($other)
        ->get(route('demos.play', $demo))
        ->assertForbidden();

    $this->actingAs($owner)
        ->get(route('demos.play', $demo))
        ->assertOk();

    $this->actingAs($other)
        ->get(route('demos.create', $song->id))
        ->assertForbidden();

    $this->actingAs($other)
        ->get(route('demos.edit', $demo))
        ->assertForbidden();

    $this->actingAs($other)
        ->get(route('demos.show', $demo))
        ->assertForbidden();

    $this->actingAs($owner)
        ->get(route('demos.show', $demo))
        ->assertOk();

    Livewire::actingAs($other)
        ->test(DemosIndex::class)
        ->call('downloadDemo', $demo->id)
        ->assertForbidden();

    Livewire::actingAs($other)
        ->test(DemosIndex::class)
        ->call('delete', $demo->id)
        ->assertForbidden();

    Livewire::actingAs($other)
        ->test(SongsIndex::class)
        ->call('delete', $song->id)
        ->assertForbidden();

    expect(Demo::find($demo->id))->not->toBeNull();
    expect(Song::find($song->id))->not->toBeNull();
});

test('users cannot delete others comments or modify/delete groups they do not own', function () {
    GroupType::create(['type_name' => 'Artist']);

    $owner = User::factory()->create();
    $member = User::factory()->create();

    $group = Group::create([
        'group_name' => 'Band A',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    GroupUser::create([
        'group_id' => $group->id,
        'user_id' => $member->id,
        'tentative' => false,
    ]);

    $song = Song::create([
        'song_name' => 'Track A',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    GroupSong::create([
        'group_id' => $group->id,
        'song_id' => $song->id,
    ]);

    $demo = Demo::create([
        'demo_name' => 'Demo A',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/a.mp3",
    ]);

    $ownerComment = Comment::create([
        'comment' => 'Owner note',
        'demo_id' => $demo->id,
        'user_id' => $owner->id,
    ]);

    Livewire::actingAs($member)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->call('commentDelete', $ownerComment->id);

    expect(Comment::find($ownerComment->id))->not->toBeNull();

    Livewire::actingAs($member)
        ->test(GroupsEdit::class, ['group' => $group])
        ->call('save')
        ->assertForbidden();

    expect($group->fresh()->owner_user_id)->toBe($owner->id);

    Livewire::actingAs($member)
        ->test(GroupsIndex::class)
        ->call('delete', $group->id)
        ->assertForbidden();

    expect(Group::find($group->id))->not->toBeNull();
});

test('unconsented users cannot bypass terms of service consent', function () {
    $user = User::factory()->withoutTnsConsent()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('tns.index'));

    $this->actingAs($user)
        ->get(route('songs.index'))
        ->assertRedirect(route('tns.index'));

    $this->actingAs($user)
        ->get('/tnsconsent')
        ->assertMethodNotAllowed();

    $this->actingAs($user)
        ->post(route('tns.consent'))
        ->assertRedirect(route('dashboard'));

    expect((bool) $user->fresh()->tnsConsented)->toBeTrue();
});

test('schedule deletion requires DELETE and public mail routes require POST with valid input', function () {
    Mail::fake();

    $owner = User::factory()->create();
    $group = Group::create([
        'group_name' => 'Schedule Band',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupUser::create([
        'group_id' => $group->id,
        'user_id' => $owner->id,
        'tentative' => false,
    ]);
    $schedule = Schedule::create([
        'group_id' => $group->id,
        'title' => 'Rehearsal',
        'start' => '2026-12-20 10:00:00',
    ]);

    $this->actingAs($owner)
        ->get("/schedule/delete/{$schedule->id}")
        ->assertMethodNotAllowed();

    $this->actingAs($owner)
        ->delete("/schedule/delete/{$schedule->id}")
        ->assertOk();

    expect(Schedule::find($schedule->id))->toBeNull();

    $this->get('/privacypolicysendmail')->assertMethodNotAllowed();
    $this->get('/inquiryNoAuthsendmail')->assertMethodNotAllowed();

    $this->post('/inquiryNoAuthsendmail', [])
        ->assertSessionHasErrors(['email', 'subject', 'body']);

    $this->post('/inquiryNoAuthsendmail', [
        'email' => 'sender@example.com',
        'subject' => 'Hello',
        'body' => 'Test inquiry',
    ])->assertRedirect(route('inquiryNoAuth'));

    $this->post('/privacypolicysendmail', [
        'email' => 'sender@example.com',
        'subject' => 'Privacy',
        'body' => 'Privacy question',
    ])->assertRedirect(route('privacypolicy'));

    Mail::assertQueued(SendToGroup::class, 2);
});

test('song demos relationship resolves demos belonging to the song', function () {
    $owner = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Relation Song',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    $first = Demo::create([
        'demo_name' => 'First',
        'song_id' => $song->id,
        'user_id' => $owner->id,
    ]);
    $second = Demo::create([
        'demo_name' => 'Second',
        'song_id' => $song->id,
        'user_id' => $owner->id,
    ]);

    expect($song->demos->pluck('id')->all())->toEqual([$first->id, $second->id]);
});

test('deleting a group owner cascades to groups and SongForm preserves description and group_type', function () {
    $owner = User::factory()->create();
    $group = Group::create([
        'group_name' => 'Cascade Group',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    $song = Song::create([
        'song_name' => 'Track With Desc',
        'description' => 'Original notes',
        'user_id' => $owner->id,
        'group_type' => 2,
    ]);

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->set('form.song_name', 'Updated Track')
        ->set('form.description', 'Updated notes')
        ->call('save')
        ->assertHasNoErrors();

    $song->refresh();
    expect($song->song_name)->toBe('Updated Track');
    expect($song->description)->toBe('Updated notes');
    expect($song->group_type)->toBe(2);

    $owner->delete();
    expect(Group::find($group->id))->toBeNull();
});
