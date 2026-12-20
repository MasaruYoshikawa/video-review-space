<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupUser extends Model
{

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'group_user';
    //
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['group_id', 'user_id', 'tentative'];

    public function groups()
    {
        return $this->belongsTo(\App\Models\Group::class, 'group_id', 'id');
    }
}
