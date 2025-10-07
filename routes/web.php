<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\Doctor\Auth\RegisteredUserController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AdminController ;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\Doctor\ScheduleController as DoctorScheduleController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('admin.profile.show');
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::delete('/profile', [AdminProfileController::class, 'destroy'])->name('admin.profile.destroy');
});





// Departments
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
Route::get('/departments/{id}/doctors', [DepartmentController::class, 'getDoctors']);
Route::get('/departments/{id}/doctors-with-schedules', [DepartmentController::class, 'getDoctorsWithSchedules'])
    ->name('departments.doctorsWithSchedules');

Route::resource('departments', DepartmentController::class);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Admin Dashboard
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// Schedule Routes
Route::get('/admin/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
Route::post('/admin/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
Route::get('/schedules/{id}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
Route::put('/schedules/{id}', [ScheduleController::class, 'update'])->name('schedules.update');
Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('schedules', ScheduleController::class)->except(['show']);
    Route::get('/departments/{id}/doctors-with-schedules', [\App\Http\Controllers\Admin\AdminController::class, 'getDoctorsWithSchedules'])->name('admin.doctors.withSchedules');
    Route::resource('doctors', DoctorController::class);
});




Route::get('admin/schedules/{id}/edit', [ScheduleController::class, 'edit'])->name('admin.schedules.edit');
Route::put('admin/schedules/{id}', [ScheduleController::class, 'update'])->name('admin.schedules.update');



// ✅ Doctor Registration Routes (only keep ONE set)
Route::get('/doctor/register', [RegisteredUserController::class, 'create'])
    ->name('doctor.register');

Route::post('/doctor/register', [RegisteredUserController::class, 'store'])
    ->name('doctor.register.store');

// Appointsment routes

Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');


// doctor Profile Routes



    Route::middleware(['auth:doctor'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/doctor/profile/edit', [DoctorController::class, 'editProfile'])->name('doctor.edit');
    Route::post('/doctor/profile/update', [DoctorController::class, 'updateProfile'])->name('doctor.update');
    Route::delete('/doctor/profile/delete', [DoctorController::class, 'deleteProfile'])->name('doctor.destroy');
});



Route::prefix('doctor')
    ->name('doctor.')
    ->middleware('auth:doctor')
    ->group(function () {
        Route::resource('schedules', DoctorScheduleController::class);
    });




Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::put('/schedules/{schedule}/max-patients', [App\Http\Controllers\Admin\ScheduleController::class, 'updateMaxPatients']);
});


 Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('doctors', \App\Http\Controllers\Admin\DoctorController::class);
});


// routes/web.php
Route::get('/departments/{department}/doctors', [App\Http\Controllers\DepartmentController::class, 'getDoctors']);
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
Route::get('/departments/{id}/doctors', [App\Http\Controllers\DepartmentController::class, 'getDoctors']);




Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('schedules', \App\Http\Controllers\Admin\ScheduleController::class);
});





Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('doctors', \App\Http\Controllers\Admin\DoctorController::class);
});


Route::prefix('admin')->name('admin.')->group(function() {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});



Route::put('/appointments/{id}/update', [AppointmentController::class, 'update'])->name('appointments.update');

Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');


Route::get('/', [DoctorController::class, 'index'])->name('home');






// manula appointemnt Routes

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/appointments/create', [AdminAppointmentController::class, 'create'])->name('appointments.create');
   Route::post('/appointments/store', [AdminAppointmentController::class, 'store'])->name('appointments.store');
   Route::get('/appointments/doctors/{department_id}', [AdminAppointmentController::class, 'getDoctors'])->name('appointments.getDoctors');
   Route::get('/appointments/schedules/{doctor_id}', [AdminAppointmentController::class, 'getSchedules'])->name('appointments.getSchedules');
});

Route::get('/get-doctors/{departmentId}', [AdminAppointmentController::class, 'getDoctors']);
Route::get('/get-schedules/{doctorId}', [AdminAppointmentController::class, 'getSchedules']);






Route::prefix('doctor')->name('doctor.')->middleware(['auth:doctor'])->group(function () {
    Route::get('doctor.dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');
});



Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth:doctor'])
    ->group(function () {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');

        // Schedule CRUD for doctor
        Route::resource('schedules', DoctorScheduleController::class);
    });


    


// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes
require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/doctor-auth.php';


