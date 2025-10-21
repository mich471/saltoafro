<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::with('universidad')->orderBy('fecha', 'desc')->paginate(12);
        return view('eventos.index', compact('eventos'));
    }
    public function show(Evento $evento)
    {
        $evento->load('universidad');
        return view('eventos.show', compact('evento'));
    }
}
