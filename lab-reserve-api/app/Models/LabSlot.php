<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSlot extends Model
{
    protected $fillable = [
        'lab_id',
        'date',
        'start_time',
        'end_time',
        'capacity',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'string',
        'end_time' => 'string',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
