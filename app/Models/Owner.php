<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    const UPDATED_AT = null;

    protected $table = 'owners';
    protected $primaryKey = 'owner_id';
    protected $fillable = ['name', 'phone'];
}
