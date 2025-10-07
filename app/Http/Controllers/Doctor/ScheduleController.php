<?php

namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    public function index()
    {
        $doctor = Auth::guard('doctor')->user();
        $schedules = Schedule::where('doctor_id', $doctor->id)->get();
        return view('doctor.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('doctor.schedules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_of_week'   => 'required|string',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'max_patients'  => 'required|integer|min:1',
        ]);

        // নতুন schedule create
    \App\Models\Schedule::create([
        'doctor_id'    => auth()->guard('doctor')->id(),
        'day_of_week'  => $request->day_of_week,
        'start_time'   => $request->start_time,
        'end_time'     => $request->end_time,
        'max_patients' => $request->max_patients,
    ]);

    return redirect()->back()->with('success', 'Schedule added successfully!');
}

    public function edit(Schedule $schedule)
    {
        $this->authorizeSchedule($schedule);
        return view('doctor.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $request->validate([
            'day_of_week'   => 'required|string',
            'start_time'    => 'required',
            'end_time'      => 'required|after:start_time',
            'max_patients'  => 'required|integer|min:1',
        ]);

        $schedule->update($request->only('day_of_week', 'start_time', 'end_time', 'max_patients'));

        return redirect()->route('doctor.schedules.index')
                         ->with('success', '✅ Schedule updated successfully!');
    }
    public function destroy(Schedule $schedule)
    {
        $this->authorizeSchedule($schedule);
        $schedule->delete();

        return redirect()->route('doctor.schedules.index')
                         ->with('success', '🗑️ Schedule deleted successfully!');
    }
    
    private function authorizeSchedule(Schedule $schedule)
    {
        if ($schedule->doctor_id !== Auth::guard('doctor')->id()) {
            abort(403);
        }
    }
}
