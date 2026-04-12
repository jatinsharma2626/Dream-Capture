<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $table = 'teams';

    protected $fillable = [
        'name',
        'role',
        'photo',
    ];

    public function socials(): BelongsToMany
    {
        return $this->belongsToMany(Social::class, 'team_socials')
            ->withPivot('url')
            ->withTimestamps();
    }
}
