<?php

use App\Livewire\Auth\Register;
use App\Livewire\Groups\Edit as GroupsEdit;
use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\GroupUser;
use App\Models\User;
use App\Notifications\InviteUser;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('group member can invite an unregistered email and re-inviting updates instead of duplicating', function () {
    Notification::fake();

    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $group = Group::create([
        'group_name' => 'Edit Team',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $owner->id, 'tentative' => false]);

    Livewire::actingAs($owner)
        ->test(GroupsEdit::class, ['group' => $group])
        ->set('email', 'NewEditor@Example.com')
        ->call('invitation')
        ->assertHasNoErrors()
        ->assertSet('email', '')
        ->assertSee('neweditor@example.com');

    $invitation = GroupInvitation::where('group_id', $group->id)
        ->where('email', 'neweditor@example.com')
        ->first();

    expect($invitation)->not->toBeNull();
    expect($invitation->accepted_at)->toBeNull();
    expect($invitation->token)->toHaveLength(64);

    Notification::assertSentTo(
        new AnonymousNotifiable,
        InviteUser::class,
        function (InviteUser $notification, array $channels, object $notifiable) use ($invitation) {
            return ($notifiable->routes['mail'] ?? null) === 'neweditor@example.com'
                && is_string($notification->registrationUrl)
                && str_contains($notification->registrationUrl, $invitation->token);
        }
    );

    $originalToken = $invitation->token;

    // Re-inviting the same email refreshes the token without creating a duplicate row
    Livewire::actingAs($owner)
        ->test(GroupsEdit::class, ['group' => $group])
        ->set('email', 'neweditor@example.com')
        ->call('invitation')
        ->assertHasNoErrors();

    expect(GroupInvitation::where('group_id', $group->id)->count())->toBe(1);
    expect($invitation->fresh()->token)->not->toBe($originalToken);
});

test('registering with a valid invite token auto-joins the user to the group', function () {
    $owner = User::factory()->create();
    $group = Group::create([
        'group_name' => 'Creator Team',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);

    $invitation = GroupInvitation::create([
        'group_id' => $group->id,
        'invited_by_user_id' => $owner->id,
        'email' => 'guest-editor@example.com',
        'token' => str_repeat('a', 64),
        'expires_at' => now()->addDays(14),
    ]);

    $this->get(route('register', [
        'email' => 'guest-editor@example.com',
        'invite' => $invitation->token,
    ]))->assertOk();

    Livewire::withQueryParams([
        'email' => 'guest-editor@example.com',
        'invite' => $invitation->token,
    ])
        ->test(Register::class)
        ->assertSet('email', 'guest-editor@example.com')
        ->set('name', 'Guest Editor')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors();

    $newUser = User::where('email', 'guest-editor@example.com')->firstOrFail();

    $membership = GroupUser::where('group_id', $group->id)
        ->where('user_id', $newUser->id)
        ->first();

    expect($membership)->not->toBeNull();
    expect((bool) $membership->tentative)->toBeFalse();
    expect($invitation->fresh()->accepted_at)->not->toBeNull();
});

test('registering without the invite token converts pending invitation to tentative dashboard invite', function () {
    $owner = User::factory()->create();
    $group = Group::create([
        'group_name' => 'Sponsor Review',
        'owner_user_id' => $owner->id,
        'group_type' => 2,
    ]);

    $invitation = GroupInvitation::create([
        'group_id' => $group->id,
        'invited_by_user_id' => $owner->id,
        'email' => 'client@example.com',
        'token' => str_repeat('b', 64),
        'expires_at' => now()->addDays(14),
    ]);

    Livewire::test(Register::class)
        ->set('name', 'Client Reviewer')
        ->set('email', 'client@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors();

    $newUser = User::where('email', 'client@example.com')->firstOrFail();

    $membership = GroupUser::where('group_id', $group->id)
        ->where('user_id', $newUser->id)
        ->first();

    expect($membership)->not->toBeNull();
    expect((bool) $membership->tentative)->toBeTrue();
    expect($invitation->fresh()->accepted_at)->not->toBeNull();
});

test('only group owner can cancel a pending unregistered invitation', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();

    $group = Group::create([
        'group_name' => 'Owner Only Cancel',
        'owner_user_id' => $owner->id,
        'group_type' => 1,
    ]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $owner->id, 'tentative' => false]);
    GroupUser::create(['group_id' => $group->id, 'user_id' => $member->id, 'tentative' => false]);

    $invitation = GroupInvitation::create([
        'group_id' => $group->id,
        'invited_by_user_id' => $owner->id,
        'email' => 'pending@example.com',
        'token' => str_repeat('c', 64),
        'expires_at' => now()->addDays(14),
    ]);

    Livewire::actingAs($member)
        ->test(GroupsEdit::class, ['group' => $group])
        ->call('cancelInvitation', $invitation->id)
        ->assertForbidden();

    expect(GroupInvitation::find($invitation->id))->not->toBeNull();

    Livewire::actingAs($owner)
        ->test(GroupsEdit::class, ['group' => $group])
        ->call('cancelInvitation', $invitation->id)
        ->assertOk();

    expect(GroupInvitation::find($invitation->id))->toBeNull();
});
