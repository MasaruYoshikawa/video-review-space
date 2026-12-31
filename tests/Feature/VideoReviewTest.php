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

    // Open-ended Range request on large local file caps response slice to 2 MB (IIS/FastCGI safe)
    $largeData = str_repeat('A', 2200000);
    Storage::disk('local')->put("demos/{$song->id}/large.mp4", $largeData);
    $largeCut = Demo::create([
        'demo_name' => 'Large Cut',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/large.mp4",
        'storage_disk' => 'local',
    ]);

    $openRange = $this->actingAs($owner)
        ->withHeaders(['Range' => 'bytes=0-'])
        ->get(route('demos.play', $largeCut));
    $openRange->assertStatus(206);
    expect($openRange->headers->get('Content-Range'))->toBe('bytes 0-2097151/2200000');
    expect($openRange->headers->get('Content-Length'))->toBe('2097152');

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
        ->assertRedirect('/project/update/' . $song->id);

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

    // Project edit shows A/B video compare controls and valid Alpine date picker handler
    Livewire::actingAs($owner)
        ->test(SongsEdit::class, ['song' => $song])
        ->assertSee(__('song.compare_side_by_side'))
        ->assertSee('<video', false)
        ->assertDontSee('x-on:click="try {', false)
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

    // Local chunked upload flow when uploads_disk=local
    Storage::fake('local');
    config(['filesystems.uploads_disk' => 'local']);
    $localPresign = $this->actingAs($owner)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'cut.mp4',
            'size_bytes' => 10,
        ])
        ->assertOk()
        ->assertJson(['mode' => 'local-chunked', 'disk' => 'local']);

    $uploadId = $localPresign->json('upload_id');
    $storageKey = $localPresign->json('storage_key');

    $this->actingAs($owner)
        ->post(route('demos.chunk', $song), [
            'upload_id' => $uploadId,
            'chunk_index' => 0,
            'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', 'HELLO'),
        ])
        ->assertOk();

    $this->actingAs($owner)
        ->post(route('demos.chunk', $song), [
            'upload_id' => $uploadId,
            'chunk_index' => 1,
            'chunk' => UploadedFile::fake()->createWithContent('chunk1.part', 'WORLD'),
        ])
        ->assertOk();

    $localComplete = $this->actingAs($owner)
        ->postJson(route('demos.complete', $song), [
            'demo_name' => 'Chunked Local MP4',
            'storage_key' => $storageKey,
            'storage_disk' => 'local',
            'mime_type' => 'video/mp4',
            'file_size_bytes' => 10,
            'upload_id' => $uploadId,
            'total_chunks' => 2,
        ])
        ->assertCreated();

    Storage::disk('local')->assertExists($storageKey);
    expect(Storage::disk('local')->get($storageKey))->toBe('HELLOWORLD');
    $localCutId = $localComplete->json('demo_id');
    Queue::assertPushed(GenerateVideoPreview::class, fn ($job) => $job->demoId === $localCutId);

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
    $fakeR2->shouldReceive('size')
        ->with("demos/{$song->id}/uploaded-cut.mp4")
        ->andReturn(500000);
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

test('instruction page renders updated video workflow guide in japanese and english without screenshots', function () {
    $this->withSession(['applocale' => 'ja'])
        ->get(route('instruction'))
        ->assertOk()
        ->assertSee('VideoReviewSpace 基本的な操作ガイド')
        ->assertSee('動画バージョン比較')
        ->assertSee('映像への直接描画')
        ->assertSee('Premiere Pro')
        ->assertSee('Gemini AI動画レビュー')
        ->assertSee('無料サービスのご利用上限について')
        ->assertSee('最大 2 GB')
        ->assertDontSee('<img', false);

    $this->withSession(['applocale' => 'en'])
        ->get(route('instruction'))
        ->assertOk()
        ->assertSee('VideoReviewSpace User Guide')
        ->assertSee('A/B Video Cut Compare')
        ->assertSee('On-Video Drawing Annotations')
        ->assertSee('Gemini AI Video Review')
        ->assertSee('Free Service Limits')
        ->assertSee('Up to 2 GB')
        ->assertDontSee('<img', false);
});

test('home page renders VideoReviewSpace features without legacy demo-hub images', function () {
    expect(file_exists(public_path('images/cut-review-preview.png')))->toBeTrue();
    expect(file_exists(public_path('llms.txt')))->toBeTrue();

    $this->withSession(['applocale' => 'ja'])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('VideoReviewSpace')
        ->assertSee('動画編集共有サービス')
        ->assertSee('他の共有方法との比較')
        ->assertSee('AI動画レビュー')
        ->assertSee('FAQPage')
        ->assertSee('VideoObject')
        ->assertSee('https://www.youtube.com/@VideoReviewSpace')
        ->assertSee('国産')
        ->assertSee('完全無料')
        ->assertSee('images/cut-review-preview.png')
        ->assertDontSee('welcome_main.png')
        ->assertDontSee('name="selectlink"', false)
        ->assertDontSee('M25.705,24.796', false);
});

test('terms of service page reflects VideoReviewSpace video files instead of song files', function () {
    $this->get(route('tns.show'))
        ->assertOk()
        ->assertSee('VideoReviewSpace')
        ->assertSee('動画ファイル')
        ->assertDontSee('楽曲ファイル');
});

test('project and cut routes use /project and /cuts URL prefixes', function () {
    $user = User::factory()->create(['tnsConsented' => true]);

    expect(route('songs.index', [], false))->toBe('/project');
    expect(route('songs.create', [], false))->toBe('/project/create');
    expect(route('demos.index', [], false))->toBe('/cuts');
    expect(route('demos.play', ['demo' => 1], false))->toBe('/cuts/1/play');

    $this->actingAs($user)
        ->get('/project')
        ->assertOk();

    $this->actingAs($user)
        ->get('/cuts')
        ->assertOk();
});

test('new users default to 2GB maxFileSize and complete enforces actual stored size', function () {
    Storage::fake('local');
    config(['filesystems.uploads_disk' => 'local']);

    $defaultUser = User::factory()->create(['tnsConsented' => true]);
    expect($defaultUser->fresh()->maxFileSize)->toBe(2048);

    $smallLimitUser = User::factory()->create([
        'tnsConsented' => true,
        'maxDemos' => 15,
        'maxFileSize' => 1, // 1 MB
    ]);
    $song = Song::create([
        'song_name' => 'Size Check Project',
        'user_id' => $smallLimitUser->id,
        'group_type' => 1,
    ]);

    $this->actingAs($smallLimitUser)
        ->withSession(['applocale' => 'ja'])
        ->get(route('demos.create', $song->id))
        ->assertOk()
        ->assertSee('ファイルを選択')
        ->assertSee('選択されていません')
        ->assertSee('最大 1MB');

    // Presign rejects oversized upload upfront
    $this->actingAs($smallLimitUser)
        ->postJson(route('demos.presign', $song), [
            'filename' => 'too-big.mp4',
            'size_bytes' => 2 * 1024 * 1024,
            'content_type' => 'video/mp4',
        ])
        ->assertStatus(422);

    // Even if client lies about file_size_bytes at complete(), server checks actual stored size and deletes file
    $spoofKey = "demos/{$song->id}/spoofed.mp4";
    Storage::disk('local')->put($spoofKey, str_repeat('A', 2 * 1024 * 1024));

    $res = $this->actingAs($smallLimitUser)
        ->postJson(route('demos.complete', $song), [
            'demo_name' => 'Spoofed Size Cut',
            'storage_key' => $spoofKey,
            'storage_disk' => 'local',
            'mime_type' => 'video/mp4',
            'file_size_bytes' => 100,
        ])
        ->assertStatus(422)
        ->assertJson([
            'message' => 'アップロードできるファイルの最大サイズは1MBです。',
        ]);

    Storage::disk('local')->assertMissing($spoofKey);
});

test('favicon lives in public and trusted ALB proxy headers preserve https scheme', function () {
    expect(file_exists(public_path('titleheadericon.png')))->toBeTrue();
    expect(filesize(public_path('titleheadericon.png')))->toBeGreaterThan(0);
    expect(file_exists(public_path('favicon.ico')))->toBeTrue();
    expect(filesize(public_path('favicon.ico')))->toBeGreaterThan(0);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('titleheadericon.png')
        ->assertDontSee('storage/titleheadericon.png');

    $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'videoreview.example.com',
        'X-Forwarded-Port' => '443',
    ])->get('/')
        ->assertOk();

    expect(request()->isSecure())->toBeTrue();
});

test('authorized editor can rename cut and update description in demo edit', function () {
    $owner = User::factory()->create(['tnsConsented' => true]);
    $outsider = User::factory()->create(['tnsConsented' => true]);
    $song = Song::create([
        'song_name' => 'Rename Test Project',
        'user_id' => $owner->id,
        'group_type' => 1,
    ]);
    $cut = Demo::create([
        'demo_name' => 'Old Cut Name',
        'description' => 'Initial note',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => "demos/{$song->id}/cut.mp4",
    ]);

    Livewire::actingAs($owner)
        ->test(\App\Livewire\Demos\Edit::class, ['demo' => $cut])
        ->set('form.demo_name', 'Final Cut v2')
        ->set('form.description', 'Audio leveled')
        ->call('updateCut')
        ->assertHasNoErrors()
        ->assertSee(__('demo.updated'));

    expect($cut->fresh()->demo_name)->toBe('Final Cut v2');
    expect($cut->fresh()->description)->toBe('Audio leveled');

    Livewire::actingAs($owner)
        ->test(\App\Livewire\Demos\Edit::class, ['demo' => $cut])
        ->set('form.demo_name', '')
        ->call('updateCut')
        ->assertHasErrors(['form.demo_name']);

    $this->actingAs($outsider)
        ->get(route('demos.edit', $cut))
        ->assertForbidden();
});
