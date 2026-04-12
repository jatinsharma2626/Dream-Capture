<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $table = 'awards';

    protected $fillable = [
        'name',
        'description',
        'year',
    ];
}
