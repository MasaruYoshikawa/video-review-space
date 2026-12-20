<?php

use App\Livewire\Schedule\Create as ScheduleCreate;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Schedule;
use App\Models\User;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('schedule create preserves chosen dates and color and blocks non-members', function () {
    $owner = User::factory()->create();
    $outsider = User::factory()->create();

    $group = Group::create([
        'group_name' => 'Rehearsal Group',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $owner->id, 'tentative' => false]);

    $this->actingAs($outsider)
        ->get(route('schedule.create', ['group_id' => $group->id]))
        ->assertForbidden();

    Livewire::actingAs($owner)
        ->test(ScheduleCreate::class, ['group_id' => $group->id])
        ->set('title', 'Studio Practice')
        ->set('start', '2026-12-25')
        ->set('startTime', '14:00')
        ->set('end', '2026-12-25')
        ->set('endTime', '16:30')
        ->set('color', '#123456')
        ->call('save')
        ->assertHasNoErrors();

    $schedule = Schedule::where('group_id', $group->id)->first();
    expect($schedule)->not->toBeNull();
    expect($schedule->start)->toBe('2026-12-25 14:00:00');
    expect($schedule->end)->toBe('2026-12-25 16:30:00');
    expect($schedule->color)->toBe('#123456');
});

test('schedule controller returns json for empty or multi-group users and preserves app timezone', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/events')
        ->assertOk()
        ->assertExactJson([]);

    $groupA = Group::create(['group_name' => 'Group A', 'owner_user_id' => $user->id, 'group_type' => 1]);
    $groupB = Group::create(['group_name' => 'Group B', 'owner_user_id' => $user->id, 'group_type' => 1]);
    $tentativeGroup = Group::create(['group_name' => 'Group C', 'owner_user_id' => $user->id, 'group_type' => 1]);

    GroupUser::create(['group_id' => $groupA->id, 'user_id' => $user->id, 'tentative' => false]);
    GroupUser::create(['group_id' => $groupB->id, 'user_id' => $user->id, 'tentative' => false]);
    GroupUser::create(['group_id' => $tentativeGroup->id, 'user_id' => $user->id, 'tentative' => true]);

    $eventA = Schedule::create(['group_id' => $groupA->id, 'title' => 'Event A', 'start' => '2026-12-20 10:00:00']);
    $eventB = Schedule::create(['group_id' => $groupB->id, 'title' => 'Event B', 'start' => '2026-12-21 12:00:00']);
    Schedule::create(['group_id' => $tentativeGroup->id, 'title' => 'Hidden C', 'start' => '2026-12-22 12:00:00']);

    $this->actingAs($user)
        ->get('/events')
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['title' => 'Event A'])
        ->assertJsonFragment(['title' => 'Event B'])
        ->assertJsonMissing(['title' => 'Hidden C']);

    $this->actingAs($user)
        ->post("/schedule/{$eventA->id}", [
            'title' => 'Updated A',
            'description' => 'Notes',
            'color' => '#abcdef',
            'start' => '2026-12-20 18:30:00',
            'end' => '2026-12-20 20:00:00',
        ])
        ->assertOk();

    $eventA->refresh();
    expect($eventA->title)->toBe('Updated A');
    expect($eventA->color)->toBe('#abcdef');
    expect((string) $eventA->start)->toBe('2026-12-20 18:30:00');
    expect((string) $eventA->end)->toBe('2026-12-20 20:00:00');

    $this->actingAs($user)
        ->post("/schedule/{$eventB->id}", [
            'start_date' => '2026-12-21T15:00:00+09:00',
            'end_date' => null,
        ])
        ->assertOk();

    expect((string) $eventB->fresh()->start)->toBe('2026-12-21 15:00:00');
    expect($eventB->fresh()->end)->toBeNull();
});

test('schedule create renders yyyy/mm/dd input in Japanese and normalizes slash dates on save', function () {
    $owner = User::factory()->create();
    $group = Group::create([
        'group_name' => 'JA Schedule Group',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $owner->id, 'tentative' => false]);

    app()->setLocale('ja');

    $this->actingAs($owner)
        ->withSession(['applocale' => 'ja'])
        ->get(route('schedule.create', ['group_id' => $group->id]))
        ->assertOk()
        ->assertSee('placeholder="yyyy/mm/dd"', false);

    $this->actingAs($owner)
        ->withSession(['applocale' => 'ja'])
        ->get(route('schedule.index'))
        ->assertOk()
        ->assertSee('placeholder="yyyy/mm/dd"', false);

    Livewire::actingAs($owner)
        ->test(ScheduleCreate::class, ['group_id' => $group->id])
        ->set('title', 'JA Rehearsal')
        ->set('start', '2026/12/28')
        ->set('end', '2026/12/29')
        ->call('save')
        ->assertHasNoErrors();

    $schedule = Schedule::where('title', 'JA Rehearsal')->first();
    expect($schedule)->not->toBeNull();
    expect((string) $schedule->start)->toBe('2026-12-28 00:00:00');
    expect((string) $schedule->end)->toBe('2026-12-29 00:00:00');
});
