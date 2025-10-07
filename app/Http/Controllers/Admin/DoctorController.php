<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Department; // 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
{
    // সব doctor এবং তাদের department সহ আনবো
    $doctors = Doctor::with('department')->get();
    return view('admin.doctors.index', compact('doctors'));
}
public function update(Request $request, Doctor $doctor)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'description' => 'nullable|string',
        'department' => 'nullable|string|max:255',
    ]);

    // If you have a department_id column instead of just name
    $department = null;
    if($request->department) {
        $department = Department::firstOrCreate(['name' => $request->department]);
        $doctor->department_id = $department->id;
    }

    $doctor->name = $request->name;
    $doctor->phone = $request->phone;
    $doctor->email = $request->email;
    $doctor->description = $request->description;
    
    $doctor->save();

    return redirect()->back()->with('success', 'Doctor updated successfully');
}
// Delete doctor
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->back()->with('success', 'Doctor deleted successfully!');
    }

}
