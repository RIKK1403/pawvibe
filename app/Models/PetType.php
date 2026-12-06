<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetType extends Model
{
    public $timestamps = false;

    protected $table = 'pet_types';
    protected $primaryKey = 'pet_type_id';
    protected $fillable = ['code', 'name'];
}
