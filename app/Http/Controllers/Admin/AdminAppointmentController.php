<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Schedule;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    /**
     * Appointment create form
     */
    public function create(Request $request)
{
    $departments = Department::all();
    $doctors = collect();   // empty initially
    $schedules = collect(); // empty initially

    return view('admin.appointments.create', compact('departments', 'doctors', 'schedules'));
}
    /**
     * Department অনুযায়ী doctors ফেরত দিবে (AJAX)
     */
    public function getDoctors($departmentId)
{
    $doctors = \App\Models\Doctor::where('department_id', $departmentId)
                ->get(['id', 'name']); // শুধু দরকারি ফিল্ড

    return response()->json($doctors);
}   
/**
     * Doctor অনুযায়ী Schedules ফেরত দিবে (AJAX)
     */
    public function getSchedules($doctorId)
{
    $schedules = \App\Models\Schedule::where('doctor_id', $doctorId)
        ->get(['id', 'day_of_week', 'start_time', 'end_time', 'max_patients']);

    return response()->json($schedules);
}

    /**
     * Appointment save (manual entry by admin)
     */
    public function store(Request $request)
{
    $request->validate([
        'manual_name'   => 'required|string|max:255',
        'manual_phone'  => 'required|string|max:20',
        'manual_age'    => 'required|integer',
        'manual_gender' => 'required|string',
        'doctor_id'     => 'required|exists:doctors,id',
        'schedule_id'   => 'required|exists:schedules,id',
    ]);

    $schedule = Schedule::findOrFail($request->schedule_id);

    // check patient count
    $today = Carbon::today()->toDateString();
    $currentCount = Appointment::where('schedule_id', $schedule->id)
        ->whereDate('appointment_date', $today)
        ->count();

    if ($currentCount >= $schedule->max_patients) {
        return back()->withErrors(['schedule_id' => 'This schedule is full, please select another.']);
    }

// schedule day অনুযায়ী next date বের করা
$today = \Carbon\Carbon::today();
$dayName = $schedule->day_of_week;

$dayIndex = match($dayName) {
    'Sunday' => 0,
    'Monday' => 1,
    'Tuesday' => 2,
    'Wednesday' => 3,
    'Thursday' => 4,
    'Friday' => 5,
    'Saturday' => 6,
    default => 0
};

$nextDate = $today->copy()->addDays(($dayIndex - $today->dayOfWeek + 7) % 7)->toDateString();
        Appointment::create([
        'manual_name'       => $request->manual_name,
        'manual_phone'      => $request->manual_phone,
        'manual_age'        => $request->manual_age,
        'manual_gender'     => $request->manual_gender,
        'doctor_id'         => $request->doctor_id,
        'schedule_id'       => $request->schedule_id,
        'appointment_date'  => $nextDate,
        'appointment_time'  => $schedule->start_time, // ✅ schedule time
        'status'            => 'pending',
    ]);

    return redirect()->route('admin.dashboard')
    ->with('success', 'Appointment created successfully');
}   
}
