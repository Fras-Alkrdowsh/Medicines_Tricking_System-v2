<?php

namespace App\Models;

use App\Models\Pharmacist;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['name'];
    public function pharmacists()
{
    return $this->belongsToMany(User::class, 'appointment_pharmacist');
}

    protected $table = 'appointments';

}
