<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    const UPDATED_AT = null;

    protected $table = 'appointments';
    protected $primaryKey = 'appointment_id';
    protected $fillable = ['owner_id', 'pet_id', 'pet_type_id', 'veterinarian_id', 'topic_id', 'appointment_time', 'status'];

    public function owner() { return $this->belongsTo(Owner::class, 'owner_id', 'owner_id'); }
    public function veterinarian() { return $this->belongsTo(Veterinarian::class, 'veterinarian_id', 'veterinarian_id'); }
    public function petType() { return $this->belongsTo(PetType::class, 'pet_type_id', 'pet_type_id'); }
}
