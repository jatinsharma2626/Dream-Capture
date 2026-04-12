<?php

namespace App\Models\cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageDetail extends Model
{
    protected $table = 'page_details';

    protected $fillable = [
        'page_id',
        'name',
        'heading',
        'description',
        'image',
        'image_alt',
        'url',
        'created_by',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
