<?php

namespace App\Livewire\Groups;

use App\Models\Group;
use Livewire\Component;
use App\Mail\SendToGroup;
use App\Livewire\Forms\GroupForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class Show extends Component
{
    public GroupForm $form;

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);


    }

    public function render()
    {
        $group = Group::find($this->form->groupModel->id);
        $users = $group->users;

        return view('livewire.group.show', compact('group', 'users'));

        // return view('livewire.group.show', ['group' => $this->form->groupModel]);

    }


    public function sendmail(): void
    {
        abort_unless($this->form->groupModel->isAccessibleBy(Auth::id()), 403);

        $this->validate([
            'form.mailbody' => ['required', 'string', 'max:5000'],
        ]);

        $group = $this->form->groupModel;
        $users = $group->users()->wherePivot('tentative', '<>', true)->get();

        if ($users->isEmpty()) {
            session()->flash('error', '送信対象のグループメンバーがいません。');
            return;
        }

        $subject = $group->group_name . 'への連絡';
        Mail::to($users)->queue(new SendToGroup($this->form->mailbody, $subject));

        $this->form->mailbody = '';
        session()->flash('message', '送信が完了しました。');
    }

}
