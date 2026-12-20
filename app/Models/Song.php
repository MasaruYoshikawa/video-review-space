<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\App;


class Song extends Model
{

    use HasFactory, Notifiable;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['song_name', 'user_id', 'description', 'ecd', 'group_type'];


    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function interactions()
    // {
    //     return $this->hasMany(\App\Models\Interaction::class, 'id', 'song_id');
    // }

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function playlistSongs()
    // {
    //     return $this->hasMany(\App\Models\PlaylistSong::class, 'id', 'song_id');
    // }

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function queueStates()
    // {
    //     return $this->hasMany(\App\Models\QueueState::class, 'id', 'current_song_id');
    // }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function demos(): HasMany
    {
        return $this->hasMany(\App\Models\Demo::class, 'song_id', 'id');
    }

    public function groups()
    {
        return $this->belongsToMany(\App\Models\Group::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    /**
     * Format the estimated completion date according to the active locale.
     */
    public function formattedEcd(?string $locale = null): ?string
    {
        if (! $this->ecd) {
            return null;
        }

        $locale ??= App::getLocale();
        $date = Carbon::parse($this->ecd);

        return $locale === 'ja'
            ? $date->format('Y/m/d')
            : $date->format('d/m/Y');
    }

    /**
     * Determine whether the given user owns the song or belongs to an artist group for it.
     */
    public function isEditableBy(int $userId): bool
    {
        if ($this->user_id === $userId) {
            return true;
        }

        $artistGroupIds = GroupUser::where('user_id', $userId)
            ->where('tentative', '<>', true)
            ->pluck('group_id');

        if ($artistGroupIds->isEmpty()) {
            return false;
        }

        $artistGroupIds = Group::whereIn('id', $artistGroupIds)
            ->where('group_type', 1)
            ->pluck('id');

        return GroupSong::whereIn('group_id', $artistGroupIds)
            ->where('song_id', $this->id)
            ->exists();
    }

    /**
     * Determine whether the given user belongs to a listener group for this song.
     */
    public function isReadableByListener(int $userId): bool
    {
        $listenerGroupIds = GroupUser::where('user_id', $userId)
            ->where('tentative', '<>', true)
            ->pluck('group_id');

        if ($listenerGroupIds->isEmpty()) {
            return false;
        }

        $listenerGroupIds = Group::whereIn('id', $listenerGroupIds)
            ->where('group_type', 2)
            ->pluck('id');

        return GroupSong::whereIn('group_id', $listenerGroupIds)
            ->where('song_id', $this->id)
            ->exists();
    }

    /**
     * Determine whether the given user can view/play this song via ownership or any active group.
     */
    public function isAccessibleBy(int $userId): bool
    {
        if ($this->user_id === $userId) {
            return true;
        }

        $groupIds = GroupUser::where('user_id', $userId)
            ->where('tentative', '<>', true)
            ->pluck('group_id');

        if ($groupIds->isEmpty()) {
            return false;
        }

        return GroupSong::whereIn('group_id', $groupIds)
            ->where('song_id', $this->id)
            ->exists();
    }
}
