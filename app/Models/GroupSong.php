<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupSong extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'group_song';
    //
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['group_id', 'song_id'];

}
