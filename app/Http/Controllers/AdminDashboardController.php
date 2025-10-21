<?php

namespace App\Http\Controllers;


use App\Models\Universidad;
use App\Models\Convocatoria;
use App\Models\Evento;
use App\Models\GrupoTrabajo;
use App\Models\Proyecto;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $universidades = Universidad::count();
        $convocatorias = Convocatoria::count();
        $eventos = Evento::count();
        $grupos = GrupoTrabajo::count();
        $proyectos = Proyecto::count();
        $usuarios = User::count();
        return view('dashboard.admin', compact('universidades', 'convocatorias', 'eventos', 'grupos', 'proyectos', 'usuarios'));
    }
}
