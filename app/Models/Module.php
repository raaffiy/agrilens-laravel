<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'image',
        'document',
        'title',
        'category',
        'short_desc',
        'long_desc',
        'benefits',
        'planting_steps',
        'care_tips',
    ];

    /**
     * Author who created this module.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Discussions linked to this module.
     */
    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }
}

