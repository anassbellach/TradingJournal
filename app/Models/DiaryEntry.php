<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiaryEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'entry_date',
        'title',
        'content',
        'mood_rating',
        'market_conditions',
        'tags',
        'screenshots',
        'related_trades',
        'key_lessons',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'market_conditions' => 'array',
        'tags' => 'array',
        'screenshots' => 'array',
        'related_trades' => 'array',
        'key_lessons' => 'array',
    ];

    /**
     * Get the user that owns the diary entry.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related trades for this diary entry.
     */
    public function trades()
    {
        if (!$this->related_trades) {
            return collect();
        }

        return Trade::whereIn('id', $this->related_trades)->get();
    }
}
