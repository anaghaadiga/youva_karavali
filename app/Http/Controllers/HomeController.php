<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Redirect users to their appropriate dashboards based on role
        if (auth()->user()->hasRole('admin')) {
            return redirect('/admin');
        }
        if (auth()->user()->hasRole('subscriber')) {
            return redirect('/dashboard/subscriber');
        }
        if (auth()->user()->hasAnyRole(['above_puc', 'below_puc'])) {
            return redirect('/dashboard/student');
        }
        
        // Fallback to student dashboard
        return redirect('/dashboard/student');
    }
}
