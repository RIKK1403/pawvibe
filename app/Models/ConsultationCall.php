<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationCall extends Model
{
    protected $table = 'consultation_calls';

    protected $fillable = ['conversation_id', 'caller_id', 'callee_id', 'type', 'status', 'answered_at', 'ended_at'];

    protected function casts(): array
    {
        return [
            'answered_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caller_id');
    }

    public function signals(): HasMany
    {
        return $this->hasMany(CallSignal::class, 'call_id');
    }

    public function involves(User $user): bool
    {
        return $user->id === $this->caller_id || $user->id === $this->callee_id;
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['ringing', 'active'], true);
    }

    /** Panggilan yang tidak dijawab 60 detik ditandai "missed"; panggilan aktif > 6 jam ditutup. */
    public static function expireStale(int $conversationId): void
    {
        static::where('conversation_id', $conversationId)
            ->where('status', 'ringing')
            ->where('created_at', '<', now()->subSeconds(60))
            ->update(['status' => 'missed', 'ended_at' => now()]);

        static::where('conversation_id', $conversationId)
            ->where('status', 'active')
            ->where('answered_at', '<', now()->subHours(6))
            ->update(['status' => 'ended', 'ended_at' => now()]);
    }

    public function toPayload(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'status' => $this->status,
            'caller_id' => $this->caller_id,
            'callee_id' => $this->callee_id,
            'caller_name' => $this->caller ? $this->caller->name : '',
        ];
    }
}
