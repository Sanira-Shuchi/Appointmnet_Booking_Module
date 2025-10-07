<?php

namespace App\Models;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Doctor extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = "doctor";

    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'department_id',
        'phone',          // ✅ Added
        'description',    // ✅ Added
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function department()
    {
        return $this->belongsTo(\App\Models\Department::class);
    }

    // ✅ Doctor → Schedule relation
    public function schedules()
    {
        return $this->hasMany(\App\Models\Schedule::class);
    }
    public function appointments()
{
    return $this->hasMany(Appointment::class, 'doctor_id', 'id');
}
}
