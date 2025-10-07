<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
class AppointmentController extends Controller
{
    
    public function store(Request $request)
{
    $request->validate([
        'doctor_id' => 'required|exists:doctors,id',
        'schedule_id' => 'required|exists:schedules,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required', //  এখানে সময় validate
        
    ]);

    try {
        // Duplicate check (exact datetime সহ)
        $exists = Appointment::where('user_id', auth()->id())
            ->where('doctor_id', $request->doctor_id)
            ->where('schedule_id', $request->schedule_id)
            ->where('appointment_date', $request->appointment_date) // এখানে full datetime match
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', '✅ Your booking is already confirmed.');
        }
//  প্রথমে schedule load করি
    $schedule = \App\Models\Schedule::findOrFail($request->schedule_id);
        // Insert new appointment
        Appointment::create([
            'user_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'schedule_id' => $request->schedule_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $schedule->start_time, //  fixed start time
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', '🎉 Appointment booked successfully.');

    } catch (\Illuminate\Database\QueryException $e) {
        if ($e->errorInfo[1] == 1062) { // duplicate entry error code
            return redirect()->back()->with('error', '✅ Your booking is already confirmed.');
        }
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }
}

public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,cancelled',
    ]);

    $appointment = Appointment::findOrFail($id);
    $appointment->status = (string) $request->input('status'); //  force string cast
    $appointment->save();

    return redirect()->back()->with('success', 'Appointment status updated successfully!');
}

public function destroy($id)
{
    $appointment = \App\Models\Appointment::where('id', $id)
                    ->where('user_id', auth()->id()) // নিশ্চিত user নিজেই cancel করছে
                    ->first();

    if (!$appointment) {
        return redirect()->back()->with('error', 'Appointment not found or unauthorized.');
    }

    $appointment->delete();

    return redirect()->back()->with('success', 'Booking cancelled successfully!');
}

}

