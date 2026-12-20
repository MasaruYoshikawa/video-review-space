<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GroupForm extends Form
{
    public ?Group $groupModel;

    public $group_id = '';
    public $group_name = '';
    public $owner_user_id = '';
    public $mailbody = '';
    public $description = '';
    public $group_type = '';

    public function rules(): array
    {
        return [
			'group_name' => 'required|string',
			'owner_user_id' => 'required',
			'description' => '',
			'group_type' => '',
        ];
    }

    public function setGroupModel(Group $groupModel): void
    {
        $this->groupModel = $groupModel;
        $this->group_id = $this->groupModel->id;
        $this->group_name = $this->groupModel->group_name;
        $this->owner_user_id = $this->groupModel->owner_user_id ?? Auth::id();
        $this->mailbody = $this->groupModel->mailbody;
        $this->description = $this->groupModel->description;
        $this->group_type = $this->groupModel->group_type;

    }

    public function store(): void
    {

        $group = $this->groupModel->create($this->validate());

        DB::table('group_user')->insert(['group_id' => $group->id,
                                         'user_id' => $this->owner_user_id,
                                         'tentative' => false]);

        $this->reset();
    }

    public function update(): void
    {
        $this->groupModel->update($this->validate());

        $this->reset();
    }
}
