<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Credit extends Model
{
    /** Default credits for new users. */
    public const DEFAULT_INITIAL_CREDITS = 20;

    protected $fillable = [
        'user_id',
        'total_credits',
        'used_credits',
    ];

    protected function casts(): array
    {
        return [
            'total_credits' => 'integer',
            'used_credits' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function remaining(): int
    {
        return max(0, $this->total_credits - $this->used_credits);
    }

    /**
     * Get remaining credits (alias for remaining() for API consistency).
     */
    public function getRemainingCredits(): int
    {
        return $this->remaining();
    }

    public function hasRemaining(int $amount = 1): bool
    {
        return $this->remaining() >= $amount;
    }

    public function deduct(int $amount = 1): bool
    {
        if (! $this->hasRemaining($amount)) {
            return false;
        }
        $this->increment('used_credits', $amount);
        return true;
    }
}
