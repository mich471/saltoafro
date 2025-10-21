<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
    $user = Auth::user();
    $proyectos = method_exists($user, 'proyectos') ? $user->proyectos()->count() : 0;
    $grupos = method_exists($user, 'grupos') ? $user->grupos()->count() : 0;
    $calificaciones = method_exists($user, 'calificaciones') ? $user->calificaciones()->count() : 0;
    return view('dashboard.student', compact('proyectos', 'grupos', 'calificaciones', 'user'));
    }
}
