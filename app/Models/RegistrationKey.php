<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class RegistrationKey extends Model
{
    protected $fillable = [
        'key',
        'is_used',
        'used_at',
        'used_by',
        'generated_by',
        'expires_at',
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by');
    }

    public static function generateKey(): string
    {
        do {
            $key = strtoupper(Str::random(16));
        } while (self::where('key', $key)->exists());

        return $key;
    }

    public function isValid(): bool
    {
        return !$this->is_used && 
               ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function markAsUsed(User $user): void
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
            'used_by' => $user->id,
        ]);
    }
}
