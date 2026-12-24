<?php

namespace App\Livewire\Groups;

use App\Models\User;
use App\Models\Group;
use App\Models\GroupInvitation;
use Livewire\Component;
use App\Models\GroupType;
use App\Models\GroupUser;
use App\Livewire\Forms\GroupForm;
use App\Notifications\InviteUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class Edit extends Component
{
    public GroupForm $form;
    public $email = '';

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);
    }

    public function save()
    {
        abort_unless($this->form->groupModel->isOwnedBy(Auth::id()), 403);

        $this->form->update();

        return $this->redirectRoute('groups.index', navigate: true);
    }

    public function invitation()
    {
        abort_unless($this->form->groupModel->isAccessibleBy(Auth::id()), 403);

        $this->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $normalizedEmail = strtolower(trim((string) $this->email));
        $inviter = Auth::user();
        $groupId = $this->form->groupModel->id;
        $groupName = $this->form->groupModel->group_name;

        $registerUser = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $registerUser) {
            $invitation = GroupInvitation::updateOrCreate(
                [
                    'group_id' => $groupId,
                    'email' => $normalizedEmail,
                ],
                [
                    'invited_by_user_id' => $inviter->id,
                    'token' => Str::random(64),
                    'accepted_at' => null,
                    'expires_at' => now()->addDays(14),
                ]
            );

            $registrationUrl = route('register', [
                'email' => $normalizedEmail,
                'invite' => $invitation->token,
            ]);

            Notification::route('mail', $normalizedEmail)
                ->notify(new InviteUser($inviter, $groupName, $registrationUrl));

            $this->email = '';
            session()->flash('invitaion_message', __('group.invitationsent_unregistered'));

            return;
        }

        if (GroupUser::where('group_id', '=', $groupId)->where('user_id', '=', $registerUser->id)->count() === 0) {
            GroupUser::insert([
                'group_id' => $groupId,
                'user_id' => $registerUser->id,
                'tentative' => true,
            ]);
        }

        Notification::route('mail', $registerUser->email)->notify(new InviteUser($inviter, $groupName));

        $this->email = '';
        session()->flash('invitaion_message', __('group.invitationsent'));
    }

    public function cancelInvitation(int $invitationId): void
    {
        abort_unless($this->form->groupModel->isOwnedBy(Auth::id()), 403);

        GroupInvitation::where('id', $invitationId)
            ->where('group_id', $this->form->groupModel->id)
            ->delete();
    }

    public function render()
    {
        $group = Group::find($this->form->groupModel->id);
        $users = $group->users;
        $pendingInvitations = $group->pendingInvitations()->get();
        $group_types = GroupType::all();

        $groupOwner = $group->isOwnedBy(Auth::id());

        return view('livewire.group.edit', compact('group', 'users', 'pendingInvitations', 'groupOwner', 'group_types'));
    }


    public function delete(User $user)
    {
        abort_unless($this->form->groupModel->isOwnedBy(Auth::id()), 403);

        $user_id = $user->id;
        $group_id = $this->form->group_id;

        $count = Group::where('id', '=', $group_id)->where('owner_user_id', '=', $user_id)->get()->count();

        if ($count === 1){
            session()->flash('message', 'グループのオーナーは削除できません。');
        } else {
            GroupUser::where('group_id', '=', $group_id)->where('user_id', '=', $user_id)->delete();
        }
    }
}
