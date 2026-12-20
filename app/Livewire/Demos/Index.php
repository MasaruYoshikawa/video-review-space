<?php

namespace App\Livewire\Demos;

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

        $demos = Demo::with(['song', 'user'])->whereIn('song_id', $songIDs)->orderByDesc('created_at')->paginate();

        return view('livewire.demo.index', compact('demos'))
            ->with('i', $this->getPage() * $demos->perPage());
    }

    public function downloadDemo(Demo $demo)
    {
        $canDownload = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isAccessibleBy(Auth::id()));
        abort_unless($canDownload, 403);

        $disk = $demo->diskName();
        if ($demo->isCloudDisk()) {
            return redirect()->away(Storage::disk($disk)->temporaryUrl(
                $demo->file_name,
                now()->addMinutes(15),
                ['ResponseContentDisposition' => 'attachment; filename="' . basename($demo->file_name) . '"']
            ));
        }

        return Storage::disk($disk)->download($demo->file_name, $demo->demo_name);
    }

    public function delete(Demo $demo)
    {
        abort_unless($demo->user_id === Auth::id(), 403);

        $demo->deleteStoredFiles();
        $demo->delete();

        return $this->redirectRoute('demos.index', navigate: true);
    }
}
