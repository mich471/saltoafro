<?php

namespace App\Http\Controllers;

use App\Models\GrupoTrabajo;
use App\Models\User;
use Illuminate\Http\Request;

class GrupoTrabajoController extends Controller
{
    public function misGrupos()
    {
        $user = auth()->user();
        $grupos = $user->grupos()->with('estudiantes')->get();
        return view('grupos.mis-grupos.grupos', compact('grupos'));
    }
    public function index()
    {
        $grupos = GrupoTrabajo::with('estudiantes')->paginate(10);
        return view('grupos.index', compact('grupos'));
    }
    public function show(GrupoTrabajo $grupo)
    {
        $grupo->load('estudiantes');
        return view('grupos.show', compact('grupo'));
    }
}
