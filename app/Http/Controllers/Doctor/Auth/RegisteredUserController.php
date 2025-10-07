<?php

namespace App\Http\Controllers\Doctor\Auth;

use App\Models\Doctor;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use App\Models\Department;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $departments = Department::all();
        return view('doctor.auth.register', compact('departments'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Doctor::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'department_id' => ['required', 'exists:departments,id'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'description'   => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'], // max 2MB
        ]);
        

        // 🔑 Cross-table email check
        $emailExists =
            DB::table('admins')->where('email', $request->email)->exists() ||
            DB::table('doctors')->where('email', $request->email)->exists() ||
            DB::table('users')->where('email', $request->email)->exists();

        if ($emailExists) {
            return back()->withErrors([
                'email' => 'This email is already registered in the system.',
            ])->withInput();
        }

        // ✅ Photo Upload
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('doctor_photos', 'public');
    }

        $doctor = Doctor::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department_id' => $request->department_id,
            'phone'         => $request->phone,
            'description'   => $request->description,
            'photo'         => $photoPath,
        ]);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Doctor registered successfully .');
    }
}
