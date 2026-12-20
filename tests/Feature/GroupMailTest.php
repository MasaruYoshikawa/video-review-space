<?php

use App\Livewire\Groups\Show as GroupsShow;
use App\Mail\SendToGroup;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('group sendmail validates body and queues mail only to non-tentative members', function () {
    Mail::fake();

    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $member = User::factory()->create(['email' => 'member@example.com']);
    $invitee = User::factory()->create(['email' => 'invitee@example.com']);

    $group = Group::create([
        'group_name' => 'Band Mail Test',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    GroupUser::create(['group_id' => $group->id, 'user_id' => $owner->id, 'tentative' => false]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $member->id, 'tentative' => false]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $invitee->id, 'tentative' => true]);

    Livewire::actingAs($owner)
        ->test(GroupsShow::class, ['group' => $group])
        ->call('sendmail')
        ->assertHasErrors(['form.mailbody']);

    Livewire::actingAs($owner)
        ->test(GroupsShow::class, ['group' => $group])
        ->set('form.mailbody', 'Practice starts at 7pm')
        ->call('sendmail')
        ->assertHasNoErrors()
        ->assertSet('form.mailbody', '');

    Mail::assertQueued(SendToGroup::class, function (SendToGroup $mail) {
        return $mail->hasTo('owner@example.com')
            && $mail->hasTo('member@example.com')
            && ! $mail->hasTo('invitee@example.com');
    });
});
