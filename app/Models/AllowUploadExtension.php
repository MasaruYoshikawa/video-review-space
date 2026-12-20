<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllowUploadExtension extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'allow_upload_extension';

    protected $fillable = ['extensions'];

}
