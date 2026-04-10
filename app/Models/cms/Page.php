<?php

namespace App\Models\cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'name',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(PageDetail::class, 'page_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function findByName(string $name): ?self
    {
        return static::where('name', $name)->with('details')->first();
    }

    public function detail(string $detailName): ?PageDetail
    {
        $this->loadMissing('details');
        return $this->details->firstWhere('name', $detailName);
    }


}
