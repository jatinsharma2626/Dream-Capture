<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = [
        'name',
        'is_active',
        'description',
        'url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
