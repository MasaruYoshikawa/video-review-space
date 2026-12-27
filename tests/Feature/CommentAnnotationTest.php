<?php

use App\Livewire\Demos\Edit as DemosEdit;
use App\Models\Comment;
use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('user can save sanitized on-video drawing annotation with a timecoded comment', function () {
    $owner = User::factory()->create();
    $song = Song::create(['song_name' => 'Annotation Project', 'user_id' => $owner->id, 'group_type' => 1]);
    $demo = Demo::create([
        'demo_name' => 'Cut v1',
        'song_id' => $song->id,
        'user_id' => $owner->id,
        'file_name' => 'demos/1/cut1.mp4',
        'storage_disk' => 'local',
    ]);

    $payload = json_encode([
        'shapes' => [
            [
                'type' => 'arrow',
                'color' => '#EF4444',
                'width' => 0.006,
                'x1' => -0.5,
                'y1' => 0.25,
                'x2' => 1.8,
                'y2' => 0.5,
            ],
            [
                'type' => 'freehand',
                'color' => 'javascript:alert(1)',
                'width' => 0.005,
                'points' => [[0.1, 0.1], [0.2, 0.2]],
            ],
            [
                'type' => 'script_injection',
                'color' => '#000000',
            ],
        ],
    ]);

    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->set('form.comment', 'Fix caption alignment here')
        ->set('timestampSeconds', 42)
        ->set('annotationPayload', $payload)
        ->call('addComment')
        ->assertHasNoErrors()
        ->assertSet('annotationPayload', null)
        ->assertDispatched('clear-video-annotation');

    $comment = Comment::where('demo_id', $demo->id)->firstOrFail();

    expect($comment->hasAnnotation())->toBeTrue();
    expect($comment->timestamp_seconds)->toBe(42);
    expect($comment->annotation_json['shapes'])->toHaveCount(2);

    // Coordinates clamped to [0, 1] and hex normalized
    expect($comment->annotation_json['shapes'][0]['type'])->toBe('arrow');
    expect($comment->annotation_json['shapes'][0]['color'])->toBe('#ef4444');
    expect($comment->annotation_json['shapes'][0]['x1'])->toEqual(0);
    expect($comment->annotation_json['shapes'][0]['x2'])->toEqual(1);

    // Invalid color fell back safely to #ef4444 and invalid shape type stripped
    expect($comment->annotation_json['shapes'][1]['type'])->toBe('freehand');
    expect($comment->annotation_json['shapes'][1]['color'])->toBe('#ef4444');

    // Badge renders in cut page
    Livewire::actingAs($owner)
        ->test(DemosEdit::class, ['demo' => $demo])
        ->assertSee('Fix caption alignment here')
        ->assertSee('showSavedAnnotation');
});
