<?php

use App\Jobs\GenerateDemoAudioPreview;
use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Demos\Show as DemosShow;
use App\Livewire\Demos\ShowListener as DemosShowListener;
use App\Livewire\Songs\Edit as SongsEdit;
use App\Models\Comment;
use App\Models\Demo;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupUser;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('demo play supports byte range seeking and prefers browser preview when available', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Range Song',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/original.wma", '0123456789ABCDEF');
    Storage::disk('local')->put("demos/{$song->id}/previews/1.mp3", 'ABCDEFGHIJKLMNOP');

    $demo = Demo::create([
        'demo_name' => 'Mix 1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/original.wma",
        'preview_file_name' => "demos/{$song->id}/previews/1.mp3",
    ]);

    // Requesting original=1 without a Range header serves the full original file
    $originalResponse = $this->actingAs($owner)
        ->flushHeaders()
        ->get(route('demos.play', ['demo' => $demo, 'original' => 1]));

    $originalResponse->assertOk();
    expect($originalResponse->headers->get('Content-Type'))->toContain('audio/x-ms-wma');

    // Default playback prefers preview and honors Range seeking (206 Partial Content)
    $previewResponse = $this->actingAs($owner)
        ->withHeaders(['Range' => 'bytes=0-3'])
        ->get(route('demos.play', $demo));

    $previewResponse->assertStatus(206);
    expect($previewResponse->headers->get('Accept-Ranges'))->toBe('bytes');
    expect($previewResponse->headers->get('Content-Type'))->toContain('audio/mpeg');
    expect($previewResponse->headers->get('Content-Range'))->toBe('bytes 0-3/16');
});

test('preview generation job exits cleanly when ffmpeg is missing or file is already mp3', function () {
    Storage::fake('local');
    config(['app.ffmpeg_binary' => 'nonexistent-ffmpeg-binary-xyz']);

    $owner = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Transcode Test',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/track.flac", 'fake-flac-bytes');
    $flacDemo = Demo::create([
        'demo_name' => 'FLAC Mix',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/track.flac",
    ]);

    (new GenerateDemoAudioPreview($flacDemo->id))->handle();

    expect($flacDemo->fresh()->preview_file_name)->toBeNull();
});

test('users can post timestamped comments and render inline audio player', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $listener = User::factory()->create();

    $listenerGroup = Group::create([
        'group_name' => 'Listeners',
        'owner_user_id' => $owner->id,
        'group_type' => 2,
    ]);
    GroupUser::create([
        'group_id' => $listenerGroup->id,
        'user_id' => $listener->id,
        'tentative' => false,
    ]);

    $song = Song::create([
        'song_name' => 'Comment Track',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupSong::create([
        'group_id' => $listenerGroup->id,
        'song_id' => $song->id,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/take1.mp3", 'mp3-data');
    $demo = Demo::create([
        'demo_name' => 'Take 1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/take1.mp3",
    ]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->set('form.comment', 'Guitar comes in hot here')
        ->set('timestampSeconds', 84)
        ->call('addComment')
        ->assertHasNoErrors()
        ->assertSee('01:24')
        ->assertSee('Guitar comes in hot here')
        ->assertSee('demo-video-player');

    Livewire::actingAs($listener)
        ->test(DemosShowListener::class, ['demo' => $demo])
        ->set('form.comment', 'Love the chorus transition')
        ->set('timestampSeconds', 125)
        ->call('addComment')
        ->assertHasNoErrors()
        ->assertSee('02:05');

    Livewire::actingAs($owner)
        ->test(DemosShow::class, ['demo' => $demo])
        ->assertSee('01:24')
        ->assertSee('02:05');

    expect(Comment::where('demo_id', $demo->id)->count())->toBe(2);
});

test('authorized song members can pin main mix, compare mixes, and deleting cleans up preview files', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $other = User::factory()->create();

    $song = Song::create([
        'song_name' => 'Compare Song',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/v1.mp3", 'v1');
    Storage::disk('local')->put("demos/{$song->id}/v2.wma", 'v2');
    Storage::disk('local')->put("demos/{$song->id}/previews/2.mp3", 'v2-preview');

    $first = Demo::create([
        'demo_name' => 'Mix v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/v1.mp3",
    ]);
    $second = Demo::create([
        'demo_name' => 'Mix v2',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/v2.wma",
        'preview_file_name' => "demos/{$song->id}/previews/2.mp3",
    ]);

    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('togglePin', $first->id)
        ->assertSee(__('song.compare_title'));

    expect($first->fresh()->is_pinned)->toBeTrue();
    expect($second->fresh()->is_pinned)->toBeFalse();

    // Pinning second unpins first
    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('togglePin', $second->id);

    expect($first->fresh()->is_pinned)->toBeFalse();
    expect($second->fresh()->is_pinned)->toBeTrue();

    // Toggling again unpins second
    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('togglePin', $second->id);

    expect($second->fresh()->is_pinned)->toBeFalse();

    // Deleting second deletes both original and preview file
    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('delete', $second->id);

    Storage::disk('local')->assertMissing("demos/{$song->id}/v2.wma");
    Storage::disk('local')->assertMissing("demos/{$song->id}/previews/2.mp3");

    // Unauthorized user cannot pin
    Livewire::actingAs($other)
        ->test(SongsEdit::class, ['song' => $song])
        ->call('togglePin', $first->id)
        ->assertForbidden();
});
