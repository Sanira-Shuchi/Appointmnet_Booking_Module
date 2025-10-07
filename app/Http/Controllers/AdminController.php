<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\User;


class AdminController extends Controller
{
    public function dashboard()
{
    $departments = \App\Models\Department::all();
    $doctors = \App\Models\Doctor::with('department')->get();
    $appointments = \App\Models\Appointment::latest()->take(1000)->get();

    return view('admin.dashboard', compact('departments', 'doctors', 'appointments'));
}
public function getDoctorsWithSchedules($id)
    {
        if ($id === "all") {
            $doctors = Doctor::with('department', 'schedules')->get();
        } else {
            $doctors = Doctor::with('department', 'schedules')
                        ->where('department_id', $id)
                        ->get();
        }

        return view('admin.partials.doctor_list', compact('doctors'));
    }


    
}
