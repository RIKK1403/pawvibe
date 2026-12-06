<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationTopic extends Model
{
    public $timestamps = false;

    protected $table = 'consultation_topics';
    protected $primaryKey = 'topic_id';
    protected $fillable = ['code', 'name'];
}
