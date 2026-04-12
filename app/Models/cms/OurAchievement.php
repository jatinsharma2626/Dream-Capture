<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class OurAchievement extends Model
{
    protected $table = 'our_achievements';

    protected $fillable = [
        'name',
        'description',
        'year',
    ];
}
