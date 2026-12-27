<?php

use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Demos\ShowListener as DemosShowListener;
use App\Models\Comment;
use App\Models\Demo;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('cut owner can resolve and reopen comments and filter by status', function () {
    $owner = User::factory()->create(['name' => 'Editor Owner']);
    $reviewer = User::factory()->create(['name' => 'Client Reviewer']);
    $song = Song::create(['song_name' => 'Vlog Ep 1', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/cut1.mp4',
        'storage_disk' => 'local',
    ]);

    $c1 = Comment::create([
        'demo_id' => $demo->id,
        'user_id' => $reviewer->id,
        'timestamp_seconds' => 25,
        'comment' => 'Fix caption typo',
    ]);
    $c2 = Comment::create([
        'demo_id' => $demo->id,
        'user_id' => $reviewer->id,
        'timestamp_seconds' => 84,
        'comment' => 'Lower BGM slightly',
    ]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->call('toggleCommentResolved', $c1->id)
        ->assertHasNoErrors();

    expect($c1->fresh()->isResolved())->toBeTrue();
    expect($c1->fresh()->resolved_by_user_id)->toBe($owner->id);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->call('setCommentFilter', 'unresolved')
        ->assertSee('Lower BGM slightly')
        ->assertDontSee('Fix caption typo')
        ->call('setCommentFilter', 'resolved')
        ->assertSee('Fix caption typo')
        ->assertDontSee('Lower BGM slightly');

    // Reopen comment
    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->call('toggleCommentResolved', $c1->id);

    expect($c1->fresh()->isResolved())->toBeFalse();
});

test('listener cannot resolve another users comment', function () {
    $owner = User::factory()->create();
    $listener = User::factory()->create();
    $song = Song::create(['song_name' => 'Shared Video', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/cut1.mp4',
        'storage_disk' => 'local',
    ]);

    $group = Group::create([
        'group_name' => 'Client Group',
        'owner_user_id' => $owner->id,
        'group_type' => 2,
    ]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $listener->id, 'tentative' => false]);
    DB::table('group_song')->insert(['group_id' => $group->id, 'song_id' => $song->id]);

    $ownerComment = Comment::create([
        'demo_id' => $demo->id,
        'user_id' => $owner->id,
        'timestamp_seconds' => 10,
        'comment' => 'Owner internal note',
    ]);

    Livewire::actingAs($listener)
        ->test(DemosShowListener::class, ['demo' => $demo])
        ->call('toggleCommentResolved', $ownerComment->id)
        ->assertForbidden();
});

test('authorized user can export premiere csv and davinci edl markers while unauthorized user gets 403', function () {
    $owner = User::factory()->create(['name' => 'Masaru', 'tnsConsented' => 1]);
    $outsider = User::factory()->create(['tnsConsented' => 1]);
    $song = Song::create(['song_name' => 'Hokkaido Trip', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/cut1.mp4',
        'storage_disk' => 'local',
    ]);

    Comment::create([
        'demo_id' => $demo->id,
        'user_id' => $owner->id,
        'timestamp_seconds' => 84,
        'comment' => 'テロップ位置を少し上げる',
    ]);
    Comment::create([
        'demo_id' => $demo->id,
        'user_id' => $owner->id,
        'timestamp_seconds' => 15,
        'comment' => '冒頭のBGMを調整',
        'resolved_at' => now(),
        'resolved_by_user_id' => $owner->id,
    ]);

    // Unauthorized outsider blocked
    $this->actingAs($outsider)
        ->get(route('demos.markers', ['demo' => $demo->id, 'format' => 'premiere']))
        ->assertForbidden();

    // Premiere Pro CSV (all comments, sorted chronologically)
    $premiereRes = $this->actingAs($owner)
        ->get(route('demos.markers', ['demo' => $demo->id, 'format' => 'premiere']));

    $premiereRes->assertOk();
    $csv = $premiereRes->getContent();
    expect($csv)->toContain('"Marker Name",Description,In,Out,Duration,"Marker Type"');
    expect($csv)->toContain('00:00:15:00');
    expect($csv)->toContain('00:01:24:00');
    expect($csv)->toContain('テロップ位置を少し上げる');

    // Premiere Pro CSV excluding resolved
    $unresolvedRes = $this->actingAs($owner)
        ->get(route('demos.markers', ['demo' => $demo->id, 'format' => 'premiere', 'include_resolved' => 0]));

    $unresolvedRes->assertOk();
    expect($unresolvedRes->getContent())->toContain('テロップ位置を少し上げる');
    expect($unresolvedRes->getContent())->not->toContain('冒頭のBGMを調整');

    // DaVinci Resolve EDL
    $davinciRes = $this->actingAs($owner)
        ->get(route('demos.markers', ['demo' => $demo->id, 'format' => 'davinci']));

    $davinciRes->assertOk();
    $edl = $davinciRes->getContent();
    expect($edl)->toContain('TITLE: Cut v1');
    expect($edl)->toContain('FCM: NON-DROP FRAME');
    expect($edl)->toContain('00:01:24:00 00:01:24:01');
    expect($edl)->toContain('|C:ResolveColorRed');
    expect($edl)->toContain('|C:ResolveColorGreen');
});
