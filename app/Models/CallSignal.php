<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallSignal extends Model
{
    const UPDATED_AT = null;

    protected $table = 'call_signals';

    protected $fillable = ['call_id', 'from_id', 'to_id', 'type', 'payload'];

    protected function casts(): array
    {
        return ['payload' => 'encrypted:array'];
    }
}
