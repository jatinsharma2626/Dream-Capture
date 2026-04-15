<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'image',
        'img_alt',
    ];
}
