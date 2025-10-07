<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'max_patients',
    ];

    // ✅ Schedule belongs to a Doctor
    public function doctor()
    {
        return $this->belongsTo(\App\Models\Doctor::class);
    }

    // Schedule.php
public function bookedAppointments()
{
    return $this->hasMany(\App\Models\Appointment::class);
}

    // আজকের appointment count
public function bookedTodayCount() {
    return $this->appointments()
                ->whereDate('appointment_date', now()->toDateString())
                ->count();
}

}
