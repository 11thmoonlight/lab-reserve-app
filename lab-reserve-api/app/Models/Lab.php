<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    protected $fillable = [
        'name',
        'city',
        'address',
        'phone',
        'status',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function slots()
    {
        return $this->hasMany(LabSlot::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
