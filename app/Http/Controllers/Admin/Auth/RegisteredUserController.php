<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Models\Admin;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('admin.auth.register');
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
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Admin::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // 🔑 cross-table email check
    $emailExists =
        DB::table('admins')->where('email', $request->email)->exists() ||
        DB::table('doctors')->where('email', $request->email)->exists() ||
        DB::table('users')->where('email', $request->email)->exists();

    if ($emailExists) {
        return back()->withErrors([
            'email' => 'This email is already registered in the system.',
        ])->withInput();
    }
    Admin::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);
    // Auth::guard('admin')->login($admin);
    return redirect()->route('admin.dashboard')
        ->with('success', 'New Admin registered successfully');
}
}
