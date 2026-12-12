<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = ['user_id', 'dokter_id', 'pet_name', 'pet_type', 'soap_notes', 'prescription'];

    protected function casts(): array
    {
        return [
            'soap_notes' => 'encrypted',
            'prescription' => 'encrypted',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function includes(User $user): bool
    {
        return $user->id === $this->user_id || $user->id === $this->dokter_id;
    }

    public function partnerFor(User $me): User
    {
        return $me->id === $this->dokter_id ? $this->user : $this->dokter;
    }
}
