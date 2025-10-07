<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function create()
    {
        $doctors = Doctor::all();
        return view('admin.schedules.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'   => 'required|exists:doctors,id',
            'day_of_week' => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required|after:start_time',
            'max_patients'=> 'required|integer|min:1'
        ]);

        // ✅ Overlap check
        $exists = Schedule::where('doctor_id',$request->doctor_id)
            ->where('day_of_week',$request->day_of_week)
            ->where(function($q) use ($request) {
                $q->whereBetween('start_time', [$request->start_time, $request->end_time])
                  ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if($exists){
            return back()->with('error','❌ This doctor already has a schedule in this time range!');
        }

        Schedule::create($request->all());

        return back()->with('success', '✅ Schedule added successfully');
    }

    

 public function edit($id)
{
    $schedule = Schedule::findOrFail($id);
    $doctors  = Doctor::all();
    return view('admin.schedules.edit', compact('schedule', 'doctors'));
}

public function update(Request $request, $id)
{
    $schedule = Schedule::findOrFail($id);

    $request->validate([
        'doctor_id'   => 'required|exists:doctors,id',
        'day_of_week' => 'required|string|max:20',
        'start_time'  => 'required',
        'end_time'    => 'required|after:start_time',
        'max_patients'=> 'required|integer|min:1'
    ]);

    // Overlap check
    $exists = Schedule::where('doctor_id', $request->doctor_id)
        ->where('day_of_week', $request->day_of_week)
        ->where('id', '!=', $id)
        ->where(function($q) use ($request) {
            $q->whereBetween('start_time', [$request->start_time, $request->end_time])
              ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
        })
        ->exists();

    if($exists){
        return back()->with('error', '❌ Overlapping schedule exists!');
    }

    $schedule->update($request->only(['doctor_id','day_of_week','start_time','end_time','max_patients']));
    return redirect()->route('admin.dashboard')->with('success','✅ Schedule updated successfully!');
}

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success','🗑️ Schedule deleted');
    }
}
