<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Social extends Model
{
    protected $table = 'socials';

    protected $fillable = [
        'name',
        'url',
    ];

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_socials')
            ->withPivot('url')
            ->withTimestamps();
    }
}
