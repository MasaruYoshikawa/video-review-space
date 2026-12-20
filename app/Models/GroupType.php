<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupType extends Model
{

            /**
         * The table associated with the model.
         *
         * @var string
         */
        protected $table = 'group_types';

        protected $fillable = [
        'type_name',
    ];
}
