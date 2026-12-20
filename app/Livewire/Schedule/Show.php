<?php

namespace App\Livewire\Schedule;

use App\Models\Group;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{

    public $group;

    public function mount(Request $request)
    {
        $this->group = $request->input('selectedGroupID');
    }

    public function render()
    {
        $groupuser = GroupUser::where('group_id', '=', $this->group)
            ->where('user_id', '=', Auth::id())
            ->where('tentative', '<>', true)
            ->first();

        if (! $groupuser) {
            return redirect('/dashboard');
        }

        $activeGroupIds = GroupUser::where('user_id', '=', Auth::id())
            ->where('tentative', '<>', true)
            ->pluck('group_id');

        $selectGroups = Group::whereIn('id', $activeGroupIds)->get();
        $schedules = Schedule::where('group_id', '=', $this->group)->get()->toArray();

        return view('livewire.schedule.index', compact('groupuser', 'selectGroups', 'schedules'));
    }


}
