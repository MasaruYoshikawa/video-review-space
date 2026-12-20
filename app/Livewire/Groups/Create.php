<?php

namespace App\Livewire\Groups;

use App\Livewire\Forms\GroupForm;
use App\Models\Group;
use App\Models\GroupType;
use Livewire\Component;

class Create extends Component
{
    public GroupForm $form;

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);

    }

    public function save()
    {

        $this->form->store();

        return $this->redirectRoute('groups.index', navigate: true);
    }

    public function render()
    {
        $group_types = GroupType::all();
        return view('livewire.group.create', compact('group_types'));
    }
}
