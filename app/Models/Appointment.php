<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';  // টেবিলের নাম স্পষ্টভাবে দিলাম

    protected $fillable = [
        'user_id',
        'doctor_id',
        'schedule_id',
        'appointment_date',
        'appointment_time',
        'status',
        'manual_name',
    'manual_phone',
    'manual_age',
    'manual_gender',
    ];

    // ✅ Relationships
    public function doctor()
{
    return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
}

public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

public function schedule()
{
    return $this->belongsTo(\App\Models\Schedule::class, 'schedule_id');
}



    
}
