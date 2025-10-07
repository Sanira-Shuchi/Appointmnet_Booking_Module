<?php

namespace App\Http\Controllers;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    // Doctor Register Form
    public function showRegisterForm()
    {
        $departments = Department::all();
        return view('doctor.register', compact('departments'));
    }

    // Edit Doctor
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        $departments = Department::all();
        return view('admin.doctors.edit', compact('doctor', 'departments'));
    }

    // Update Doctor
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:6',
        ]);

        // Photo Upload
        $photoPath = $doctor->photo;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->update([
            'name' => $request->name,
            'department_id' => $request->department_id,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'photo' => $photoPath,
            'password' => $request->password ? bcrypt($request->password) : $doctor->password,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Doctor updated successfully!');
    }

    // Delete Doctor
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Doctor deleted successfully.');
    }

    // ✅ New: Get Doctors by Department (For User Dashboard)
    public function getByDepartment($id)
    {
        $doctors = Doctor::with(['department', 'schedules']) // eager load
            ->where('department_id', $id)
            ->get();

        return response()->json($doctors);
    }

    // ✅ Doctor Dashboard with appointments
    public function dashboard()
    {
        // Logged-in doctor নাও
    $doctor = Auth::guard('doctor')->user();

    // যদি null হয়, তাহলে fallback
    if (!$doctor) {
        return redirect()->route('login')->with('error', 'Doctor not authenticated.');
    }

    // Doctor এর সব appointments আনো (user relation সহ)
    $appointments = $doctor->appointments()->with('user')->get();
    return view('doctor.dashboard', compact('doctor', 'appointments'));
    }

    // Doctor Edit Own Profile
    public function editProfile()
    {
        $doctor = Auth::guard('doctor')->user();
        $departments = Department::all();
        return view('doctor.edit', compact('doctor', 'departments'));
    }
    // Doctor Update Own Profile
    public function updateProfile(Request $request)
    {
        $doctor = Auth::guard('doctor')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:6',
        ]);
        $photoPath = $doctor->photo;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->update([
            'name' => $request->name,
            'department_id' => $request->department_id,
            'phone' => $request->phone,
            'description' => $request->description,
            'photo' => $photoPath,
            'password' => $request->password ? bcrypt($request->password) : $doctor->password,
        ]);

        return redirect()->route('doctor.dashboard')->with('success', 'Profile updated successfully!');
    }

    // Doctor Delete Own Profile
    public function deleteProfile()
    {
        $doctor = Auth::guard('doctor')->user();

        Auth::guard('doctor')->logout();
        $doctor->delete();

        return redirect('doctor.dashboard')->with('success', 'Your account has been deleted.');
    }
    
    public function index()
    {
        $doctors = Doctor::with('department')->get(); // department relation
        return view('welcome', compact('doctors')); // welcome.blade.php বা আপনার view
    }
}
