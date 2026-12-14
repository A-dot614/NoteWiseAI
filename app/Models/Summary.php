<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Summary extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'original_text',
        'summary_text',
        'keywords',
        'length_type',
        'engine',
        'language',
        'original_word_count',
        'summary_word_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'keywords' => 'array',
        'original_word_count' => 'integer',
        'summary_word_count' => 'integer',
    ];

    /**
     * Get the user that owns the summary.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the compression percentage (original vs summary word count).
     */
    public function compressionPercentage(): float|int
    {
        if ($this->original_word_count <= 0) {
            return 0;
        }

        return round(
            (1 - ($this->summary_word_count / $this->original_word_count)) * 100,
            1
        );
    }

    /**
     * Get the estimated reading time saved in minutes (200 wpm).
     */
    public function readingTimeSaved(): float
    {
        $savedWords = max(0, $this->original_word_count - $this->summary_word_count);

        return round($savedWords / 200, 1);
    }

    /**
     * Determine whether the summary was created by a guest user.
     */
    public function isGuest(): bool
    {
        return $this->user_id === null;
    }
}
