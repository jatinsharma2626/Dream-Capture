<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    protected $table = 'socials';

    protected $fillable = [
        'name',
        'url',
    ];
}
