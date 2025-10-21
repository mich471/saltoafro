<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\GrupoTrabajo;
use App\Models\Calificacion;
use App\Http\Requests\StoreProyectoRequest;
use App\Http\Requests\StoreCalificacionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    /**
     * Muestra los proyectos del estudiante autenticado.
     */
    
    public function index()
    {
        $proyectos = Proyecto::with('estudiante', 'grupoTrabajo')->orderBy('created_at', 'desc')->paginate(10);
        return view('proyectos.index', compact('proyectos'));
    }

    public function misProyectos()
    {
        $user = Auth::user();
        $proyectos = Proyecto::where('user_id', $user->id)->orderBy('created_at', 'desc')->paginate(10);
        return view('proyectos.mis-proyectos.proyectos', compact('proyectos'));
    }
    
    public function show(Proyecto $proyecto)
    {
        $proyecto->load('estudiante', 'grupoTrabajo', 'calificaciones.usuario');
        return view('proyectos.show', compact('proyecto'));
    }

    public function create()
    {
        $grupos = GrupoTrabajo::all();
        return view('proyectos.create', compact('grupos'));
    }

    public function store(StoreProyectoRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        if ($request->hasFile('archivo')) {
            $data['archivo'] = $request->file('archivo')->store('proyectos', 'public');
        }
        $proyecto = Proyecto::create($data);
        return redirect()->route('proyectos.show', $proyecto)->with('success', 'Proyecto publicado correctamente.');
    }

    public function storeCalificacion(StoreCalificacionRequest $request, Proyecto $proyecto)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $proyecto->calificaciones()->create($data);
        return back()->with('success', '¡Gracias por tu calificación!');
    }
}
