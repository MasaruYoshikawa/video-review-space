<?php

namespace App\Livewire\Settings;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DeleteUserForm extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        abort_unless(filled(Auth::user()?->password), 403);

        $this->validate([
            'password' => ['string', 'current_password'],
        ]);

        $user = Auth::user();
        $ownedSongIds = Song::where('user_id', $user->id)->pluck('id');
        $filesByDisk = Demo::where('user_id', $user->id)
            ->orWhereIn('song_id', $ownedSongIds)
            ->get()
            ->groupBy(fn (Demo $demo) => $demo->diskName())
            ->map(fn ($group) => $group->flatMap(fn (Demo $demo) => $demo->storedFilePaths())->unique()->all())
            ->all();

        tap($user, $logout(...))->delete();

        foreach ($filesByDisk as $disk => $paths) {
            if (! empty($paths)) {
                Storage::disk($disk)->delete($paths);
            }
        }

        $this->redirect('/', navigate: true);
    }
}
