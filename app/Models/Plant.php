<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plant extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'species',
        'photo_url',
        'care_consistency',
        'is_neglected',
    ];

    protected $casts = [
        'care_consistency' => 'integer',
        'is_neglected' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function careTasks(): HasMany
    {
        return $this->hasMany(CareTask::class);
    }
}
