<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('departments', 'public');
        }

        Department::create([
            'name' => $request->name,
            'image' => $path,
        ]);

        return back()->with('success', 'Department added successfully!');
    }

    // ✅ এখানে schedules সহ doctors load হবে 
    public function getDoctors($id)
{
    $department = \App\Models\Department::with(['doctors.schedules'])->findOrFail($id);
    // Eager load schedules + booked appointments
    $department = \App\Models\Department::with(['doctors.schedules.bookedAppointments'])->findOrFail($id);
    return response()->json($department->doctors);
  
}


public function getDoctorsWithSchedules($id)
{
    if ($id === "all") {
        $doctors = \App\Models\Doctor::with('department', 'schedules')->get();
    } else {
        $doctors = \App\Models\Doctor::with('department', 'schedules')
                    ->where('department_id', $id)
                    ->get();
    }

    return view('admin.partials.doctor_list', compact('doctors'));
}

public function edit($id)
{
    $department = Department::findOrFail($id);
    return view('admin.departments.edit', compact('department'));
}

public function update(Request $request, $id)
{
    $department = Department::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $department->name = $request->name;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('departments', 'public');
        $department->image = $imagePath;
    }

    $department->save();

    // ✅ Save করার পর Admin Dashboard এ redirect
    return redirect()->route('admin.dashboard')
                     ->with('success', 'Department updated successfully!');
}

public function destroy($id)
{
    $department = Department::findOrFail($id);
    $department->delete();

    return redirect()->route('admin.dashboard')
                     ->with('success', 'Department deleted successfully!');
}


}

