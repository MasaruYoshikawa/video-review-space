<?php

use App\Jobs\GenerateAiVideoReview;
use App\Livewire\Demos\Edit as DemosEdit;
use App\Livewire\Demos\ShowListener as DemosShowListener;
use App\Models\Demo;
use App\Models\DemoAiReview;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Song;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('cut owner can trigger ai video review and daily quota is enforced', function () {
    Queue::fake();
    config()->set('services.gemini.api_key', 'test-gemini-key');
    config()->set('services.gemini.daily_limit_per_user', 2);
    config()->set('services.gemini.max_duration_seconds', 900);

    $owner = User::factory()->create();
    $song = Song::create(['song_name' => 'Test Project', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Rough Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/sample.mp4',
        'storage_disk' => 'local',
        'duration_seconds' => 120,
    ]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->set('aiReviewFocus', 'hook_pacing')
        ->call('requestAiReview')
        ->assertHasNoErrors();

    $review = DemoAiReview::where('demo_id', $demo->id)->first();
    expect($review)->not->toBeNull();
    expect($review->status)->toBe('pending');
    expect($review->focus)->toBe('hook_pacing');

    Queue::assertPushed(GenerateAiVideoReview::class, fn ($job) => $job->reviewId === $review->id);

    // Mark first completed and add second completed to hit daily limit of 2
    $review->update(['status' => 'completed']);
    DemoAiReview::create([
        'demo_id' => $demo->id,
        'requested_by_user_id' => $owner->id,
        'status' => 'completed',
        'focus' => 'general',
        'locale' => 'ja',
    ]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->call('requestAiReview')
        ->assertSet('aiReviewError', fn ($val) => is_string($val) && $val !== '');

    expect(DemoAiReview::where('demo_id', $demo->id)->count())->toBe(2);
});

test('reviewer listener cannot trigger ai review on a shared cut', function () {
    Queue::fake();
    config()->set('services.gemini.api_key', 'test-gemini-key');

    $owner = User::factory()->create();
    $listener = User::factory()->create();
    $song = Song::create(['song_name' => 'Client Project', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Client Cut',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/client.mp4',
        'storage_disk' => 'local',
        'duration_seconds' => 60,
    ]);

    $listenerGroup = Group::create([
        'group_name' => 'Clients',
        'owner_user_id' => $owner->id,
        'group_type' => 2,
    ]);
    GroupUser::create(['group_id' => $listenerGroup->id, 'user_id' => $listener->id, 'tentative' => false]);
    DB::table('group_song')->insert(['group_id' => $listenerGroup->id, 'song_id' => $song->id]);

    Livewire::actingAs($listener)
        ->test(DemosShowListener::class, ['demo' => $demo])
        ->call('requestAiReview')
        ->assertForbidden();

    Queue::assertNothingPushed();
});

test('generate ai video review job uploads to gemini, saves structured review, and deletes remote file', function () {
    Storage::fake('local');
    Storage::disk('local')->put('demos/1/tiny.mp4', 'fake-video-bytes');

    config()->set('services.gemini.api_key', 'test-gemini-key');
    config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

    Http::fake([
        'https://generativelanguage.googleapis.com/upload/v1beta/files' => Http::response(
            [],
            200,
            ['X-Goog-Upload-URL' => 'https://generativelanguage.googleapis.com/upload/v1beta/files?upload_id=abc']
        ),
        'https://generativelanguage.googleapis.com/upload/v1beta/files?upload_id=abc' => Http::response([
            'file' => [
                'name' => 'files/temp123',
                'uri' => 'https://generativelanguage.googleapis.com/v1beta/files/temp123',
                'state' => 'ACTIVE',
            ],
        ], 200),
        'https://generativelanguage.googleapis.com/v1beta/files/temp123' => Http::sequence()
            ->push(['name' => 'files/temp123', 'state' => 'ACTIVE'], 200)
            ->push([], 200),
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [[
                        'text' => json_encode([
                            'overall_score' => 86,
                            'summary' => '分かりやすくまとまった紹介動画です。',
                            'strengths' => ['ナレーションが明瞭', '画面遷移が自然'],
                            'suggestions' => [
                                [
                                    'timestamp_seconds' => 15,
                                    'category' => 'フック',
                                    'priority' => 'high',
                                    'title' => '冒頭に完成イメージを先に表示',
                                    'detail' => '最初の5秒で完成後の比較画面を少し見せると離脱が減ります。',
                                ],
                            ],
                        ], JSON_UNESCAPED_UNICODE),
                    ]],
                ],
            ]],
        ], 200),
    ]);

    $owner = User::factory()->create();
    $song = Song::create(['song_name' => 'Review Job Project', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Intro Cut',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/tiny.mp4',
        'storage_disk' => 'local',
        'duration_seconds' => 90,
    ]);

    $review = DemoAiReview::create([
        'demo_id' => $demo->id,
        'requested_by_user_id' => $owner->id,
        'status' => 'pending',
        'focus' => 'general',
        'locale' => 'ja',
    ]);

    (new GenerateAiVideoReview($review->id))->handle(app(\App\Services\GeminiVideoReviewService::class));

    $review->refresh();
    expect($review->status)->toBe('completed');
    expect($review->overall_score)->toBe(86);
    expect($review->summary)->toBe('分かりやすくまとまった紹介動画です。');
    expect($review->strengths)->toHaveCount(2);
    expect($review->suggestions)->toHaveCount(1);
    expect($review->suggestions[0]['timestamp_seconds'])->toBe(15);

    Http::assertSent(fn ($request) => $request->method() === 'DELETE'
        && $request->url() === 'https://generativelanguage.googleapis.com/v1beta/files/temp123');
});
