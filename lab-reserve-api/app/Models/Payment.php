<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id',
        'amount',
        'gateway',
        'status',
        'ref_id',
        'authority',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
