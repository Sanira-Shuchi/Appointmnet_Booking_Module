<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('dashboard', compact('departments'));
    }
    
}

