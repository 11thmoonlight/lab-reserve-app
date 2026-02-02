<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'lab_id',
        'name',
        'price',
        'duration_minutes',
        'status',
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
