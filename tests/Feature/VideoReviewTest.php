<?php

use App\Jobs\GenerateVideoPreview;
use App\Livewire\Demos\Create as DemosCreate;
use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Songs\Edit as SongsEdit;
use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('video play supports byte range seeking, prefers h264 proxy, and serves authorized thumbnails', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $other = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Ep. 10 Review',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/raw_cut.mov", '0123456789ABCDEF');
    Storage::disk('local')->put("demos/{$song->id}/previews/1.mp4", 'ABCDEFGHIJKLMNOP');
    Storage::disk('local')->put("demos/{$song->id}/thumbnails/1.jpg", 'fake-jpeg-bytes');

    $cut = Demo::create([
        'demo_name' => 'Rough Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/raw_cut.mov",
        'storage_disk' => 'local',
        'preview_file_name' => "demos/{$song->id}/previews/1.mp4",
        'thumbnail_path' => "demos/{$song->id}/thumbnails/1.jpg",
        'width' => 1920,
        'height' => 1080,
        'duration_seconds' => 135,
        'file_size_bytes' => 5242880,
        'transcode_status' => 'ready',
    ]);

    // Original=1 returns QuickTime MIME
    $originalResponse = $this->actingAs($owner)
        ->flushHeaders()
        ->get(route('demos.play', ['demo' => $cut, 'original' => 1]));
    $originalResponse->assertOk();
    expect($originalResponse->headers->get('Content-Type'))->toContain('video/quicktime');

    // Default playback prefers MP4 proxy and honors Range seeking
    $proxyResponse = $this->actingAs($owner)
        ->withHeaders(['Range' => 'bytes=0-3'])
        ->get(route('demos.play', $cut));
    $proxyResponse->assertStatus(206);
    expect($proxyResponse->headers->get('Content-Type'))->toContain('video/mp4');
    expect($proxyResponse->headers->get('Accept-Ranges'))->toBe('bytes');

    // Authorized owner can view thumbnail, unauthorized user gets 403
    $this->actingAs($owner)
        ->flushHeaders()
        ->get(route('demos.thumbnail', $cut))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    $this->actingAs($other)
        ->flushHeaders()
        ->get(route('demos.thumbnail', $cut))
        ->assertForbidden();

    // Player view renders <video>, poster URL, resolution, and formatted duration
    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $cut])
        ->assertSee('<video', false)
        ->assertSee('demo-video-player')
        ->assertSee('1920x1080')
        ->assertSee('02:15')
        ->assertSee('5.0 MB');
});

test('video upload dispatches GenerateVideoPreview and exits cleanly when ffmpeg is unavailable', function () {
    Storage::fake('local');
    Queue::fake();
    config(['app.ffmpeg_binary' => 'nonexistent-ffmpeg-binary-xyz']);

    $owner = User::factory()->create([
        'maxDemos' => 10,
        'maxFileSize' => 50,
    ]);
    $song = Song::create([
        'song_name' => 'Channel Vlog #5',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    $mp4 = UploadedFile::fake()->create('cut_v1.mp4', 500, 'video/mp4');

    Livewire::actingAs($owner)
        ->test(DemosCreate::class, ['songid' => $song->id])
        ->set('form.demo_name', 'Cut v1')
        ->set('demo_file', $mp4)
        ->call('save')
        ->assertRedirect('/songs/update/' . $song->id);

    $cut = Demo::where('song_id', $song->id)->firstOrFail();
    expect($cut->storage_disk)->toBe('local');
    expect($cut->file_size_bytes)->toBeGreaterThan(0);
    expect($cut->transcode_status)->toBe('pending');
    Queue::assertPushed(GenerateVideoPreview::class, fn ($job) => $job->demoId === $cut->id);

    // Running job when ffmpeg is missing sets mp4 to ready and mov to skipped cleanly
    (new GenerateVideoPreview($cut->id))->handle();
    expect($cut->fresh()->transcode_status)->toBe('ready');

    Storage::disk('local')->put("demos/{$song->id}/prores.mov", 'mov-bytes');
    $movCut = Demo::create([
        'demo_name' => 'ProRes Cut',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/prores.mov",
        'storage_disk' => 'local',
        'transcode_status' => 'pending',
    ]);
    (new GenerateVideoPreview($movCut->id))->handle();
    expect($movCut->fresh()->transcode_status)->toBe('skipped');
});

test('deleting a video cut removes original, preview proxy, and thumbnail', function () {
    Storage::fake('local');

    $owner = User::factory()->create();
    $song = Song::create([
        'song_name' => 'Cleanup Video',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    Storage::disk('local')->put("demos/{$song->id}/v1.mov", 'orig');
    Storage::disk('local')->put("demos/{$song->id}/previews/1.mp4", 'proxy');
    Storage::disk('local')->put("demos/{$song->id}/thumbnails/1.jpg", 'thumb');

    Storage::disk('local')->put("demos/{$song->id}/v2.mp4", 'orig2');

    $cut1 = Demo::create([
        'demo_name' => 'Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/v1.mov",
        'preview_file_name' => "demos/{$song->id}/previews/1.mp4",
        'thumbnail_path' => "demos/{$song->id}/thumbnails/1.jpg",
    ]);

    Demo::create([
        'demo_name' => 'Cut v2',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/v2.mp4",
    ]);

    // Project edit shows A/B video compare controls
    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->assertSee(__('song.compare_side_by_side'))
        ->assertSee('<video', false)
        ->call('delete', $cut1->id);

    Storage::disk('local')->assertMissing("demos/{$song->id}/v1.mov");
    Storage::disk('local')->assertMissing("demos/{$song->id}/previews/1.mp4");
    Storage::disk('local')->assertMissing("demos/{$song->id}/thumbnails/1.jpg");
});

test('cloud presign, completion, and signed temporaryUrl redirects enforce auth and policies', function () {
    Queue::fake();

    $owner = User::factory()->create([
        'maxDemos' => 5,
        'maxFileSize' => 100,
    ]);
    $other = User::factory()->create();

    $song = Song::create([
        'song_name' => 'R2 Cloud Project',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);

    // Unauthorized user blocked
    $this->actingAs($other)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'cut.mp4',
            'size_bytes' => 1024,
        ])
        ->assertForbidden();

    // Disallowed extension rejected with 422
    $this->actingAs($owner)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'malware.exe',
            'size_bytes' => 1024,
        ])
        ->assertStatus(422);

    // Local mode response when uploads_disk=local
    config(['filesystems.uploads_disk' => 'local']);
    $this->actingAs($owner)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'cut.mp4',
            'size_bytes' => 1024,
        ])
        ->assertOk()
        ->assertJson(['mode' => 'local', 'disk' => 'local']);

    // Cloud R2 presign, complete, and temporaryUrl redirect via mocked r2 disk
    config(['filesystems.uploads_disk' => 'r2']);
    $localDisk = Storage::disk('local');
    $fakeR2 = Mockery::mock(\Illuminate\Contracts\Filesystem\Cloud::class);
    $fakeR2->shouldReceive('temporaryUploadUrl')
        ->once()
        ->andReturn([
            'url' => 'https://r2.example.com/presigned-put',
            'headers' => ['Content-Type' => ['video/mp4']],
        ]);
    $fakeR2->shouldReceive('exists')
        ->with("demos/{$song->id}/uploaded-cut.mp4")
        ->andReturn(true);
    $fakeR2->shouldReceive('exists')
        ->with("demos/{$song->id}/thumbnails/thumb.jpg")
        ->andReturn(true);
    $fakeR2->shouldReceive('temporaryUrl')
        ->twice()
        ->andReturn('https://r2.example.com/signed-read');

    Storage::shouldReceive('disk')
        ->with('local')
        ->andReturn($localDisk);
    Storage::shouldReceive('disk')
        ->with('r2')
        ->andReturn($fakeR2);

    $presign = $this->actingAs($owner)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'cut.mp4',
            'size_bytes' => 500000,
            'content_type' => 'video/mp4',
        ])
        ->assertOk()
        ->assertJson([
            'mode' => 'put',
            'disk' => 'r2',
            'url' => 'https://r2.example.com/presigned-put',
        ]);

    // Prefix mismatch rejected
    $this->actingAs($owner)
        ->postJson(route('demos.complete', $song), [
            'demo_name' => 'Cut R2',
            'storage_key' => 'demos/99999/hijack.mp4',
            'storage_disk' => 'r2',
            'file_size_bytes' => 500000,
        ])
        ->assertStatus(422);

    $complete = $this->actingAs($owner)
        ->postJson(route('demos.complete', $song), [
            'demo_name' => 'Cut R2',
            'description' => 'Uploaded directly to R2',
            'storage_key' => "demos/{$song->id}/uploaded-cut.mp4",
            'storage_disk' => 'r2',
            'mime_type' => 'video/mp4',
            'file_size_bytes' => 500000,
        ])
        ->assertCreated();

    $cutId = $complete->json('demo_id');
    $cut = Demo::findOrFail($cutId);
    $cut->update(['thumbnail_path' => "demos/{$song->id}/thumbnails/thumb.jpg"]);

    Queue::assertPushed(GenerateVideoPreview::class, fn ($job) => $job->demoId === $cutId);

    $this->actingAs($owner)
        ->get(route('demos.play', $cut))
        ->assertRedirect('https://r2.example.com/signed-read');

    $this->actingAs($owner)
        ->get(route('demos.thumbnail', $cut))
        ->assertRedirect('https://r2.example.com/signed-read');
});
