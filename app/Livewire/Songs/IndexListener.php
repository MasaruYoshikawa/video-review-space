<?php

namespace App\Livewire\Songs;

use App\Models\Song;
use App\Models\Group;
use Livewire\Component;
use App\Models\GroupSong;
use App\Models\GroupUser;
use Illuminate\View\View;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class IndexListener extends Component
{
    use WithPagination;

    public function render(): View
    {

        //Get GroupIDs belong to User
        $groupIDs = GroupUser::where('user_id', '=', Auth::Id())
        ->where('tentative', '<>', true)
        ->pluck('group_id');

        //Get Only Listner Group
        $groupIDs = Group::whereIn('id', $groupIDs)->where('group_type', '=', 2)->pluck('id')->toarray();

        //Get SongIDs belong to GroupIDs
        $songIDs = GroupSong::whereIn('group_id', $groupIDs)->pluck('song_id')->toarray();

        $songs = Song::with('user')->whereIn('id', $songIDs)->paginate();

        $listner = true;
        return view('livewire.song.index', compact('songs', 'listner'))
            ->with('i', $this->getPage() * $songs->perPage());
    }

}
