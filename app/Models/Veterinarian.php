<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veterinarian extends Model
{
    const UPDATED_AT = null;

    protected $table = 'veterinarians';
    protected $primaryKey = 'veterinarian_id';
    protected $fillable = ['name', 'specialty'];
}
