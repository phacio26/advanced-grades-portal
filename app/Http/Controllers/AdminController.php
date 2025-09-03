<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with all students and their grade information.
     */
 public function dashboard()
{
    $students = User::where('role', 'student')
                    ->with(['grades.module', 'program'])  
                    ->withCount('modules')
                    ->latest()->get();
                    
    return view('admin.dashboard', ['students' => $students]);
}
}