<?php

namespace App\Livewire\Dashboard;

use App\Models\Demo;
use App\Models\Group;
use App\Models\Song;
use Livewire\Component;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{

    public function render(): View
    {

        //Information
        if(App::currentLocale() == 'ja')
        {
            $InformationFromAdmin = ['VideoReviewSpaceへようこそ！',
                                    'お問合せフォームより、ご意見、ご感想を',
                                    'ぜひお聞かせください。'];
        }else{
            $InformationFromAdmin = ['Welcome to VideoReviewSpace!',
                                    'Please give us your feedback',
                                    'from Inquiry'];
        }

        //Inviting Group
        $InvitingGroupID = DB::table('group_user')
        ->where('user_id','=', Auth::Id())
        ->where('tentative', '=', true)
        ->pluck('group_id');

        if (is_null($InvitingGroupID) == false)
        {
            $InvitingGroups = Group::whereIn('id', $InvitingGroupID)
            ->get();
        }

        //Latest Demo (active groups + songs owned by the user)
        $BelongingGroupID = DB::table('group_user')
            ->where('user_id', '=', Auth::Id())
            ->where('tentative', '<>', true)
            ->pluck('group_id');

        $groupSongIds = DB::table('group_song')
            ->whereIn('group_id', $BelongingGroupID)
            ->pluck('song_id');

        $ownedSongIds = Song::where('user_id', '=', Auth::Id())->pluck('id');

        $accessibleSongIds = $groupSongIds->merge($ownedSongIds)->unique();

        $LatestDemo = Demo::with('song')
            ->whereIn('song_id', $accessibleSongIds)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('livewire.dashboard.index', compact('InformationFromAdmin', 'InvitingGroups', 'LatestDemo'));

    }

    public function joinGroup(int $groupId): void
    {
        DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', Auth::id())
            ->where('tentative', true)
            ->update(['tentative' => false]);
    }

}
