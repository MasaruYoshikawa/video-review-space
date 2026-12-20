<?php

namespace App\Livewire\Songs;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use App\Models\GroupSong;
use App\Models\GroupUser;
use Illuminate\View\View;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {

        //Get GroupIDs belong to User
        $groupIDs = GroupUser::where('user_id', '=', Auth::Id())
        ->where('tentative', '<>', true)
        ->pluck('group_id')->toarray();

        //Get SongIDs belong to GroupIDs
        $songIDs = GroupSong::whereIn('group_id', $groupIDs)->pluck('song_id')->toarray();

        //Owning songs ID
        $ownerSongIDs = Song::where('user_id', '=', Auth::Id())->pluck('id')->toarray();

        $songIDs = array_merge($songIDs, $ownerSongIDs);

        $songs = Song::with(['user', 'groups'])->whereIn('id', $songIDs)->paginate();

        $listner = false;

        return view('livewire.song.index', compact('songs', 'listner'))
            ->with('i', $this->getPage() * $songs->perPage());
    }

    public function delete(Song $song)
    {
        abort_unless($song->user_id === Auth::id(), 403);

        //Delete Linked Demo
        $demos = Demo::where('song_id', '=', $song->id)->get();

        foreach ($demos as $demo) {
            $demo->deleteStoredFiles();
            $demo->delete();
       }

        $song->delete();

        return $this->redirectRoute('songs.index', navigate: true);
    }
}
