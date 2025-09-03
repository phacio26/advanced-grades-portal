<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectAuthenticatedUsers extends Controller
{
    public function home()
    {
        if (auth()->user()->role == 'admin') {
            return redirect('/admin/dashboard');
        } elseif (auth()->user()->role == 'student') {
            return redirect('/student/dashboard');
        } else {
            // Default redirect if role is not set
            return redirect('/login');
        }
    }
}