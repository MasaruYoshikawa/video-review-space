<?php

namespace App\Livewire\Groups;

use App\Models\Group;
use Livewire\Component;
use App\Models\GroupUser;
use Illuminate\View\View;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {

        //Get GroupIDs belong to User
        $groupIDs = GroupUser::where('user_id', '=', Auth::Id())
        ->where('tentative', '<>', true)
        ->pluck('group_id')->toarray();

        //Owning Group ID
        $ownerGroupIDs = Group::where('owner_user_id', '=', Auth::Id())->pluck('id')->toarray();

        $groupIDs = array_merge($groupIDs, $ownerGroupIDs);

        $groups = Group::with(['owner_user', 'group_types', 'users'])->whereIn('id', $groupIDs)->paginate();

        return view('livewire.group.index', compact('groups'))
            ->with('i', $this->getPage() * $groups->perPage());
    }

    public function delete(Group $group)
    {
        abort_unless($group->isOwnedBy(Auth::id()), 403);

        $group->delete();

        return $this->redirectRoute('groups.index', navigate: true);
    }
}
