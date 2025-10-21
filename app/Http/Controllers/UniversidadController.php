<?php

namespace App\Http\Controllers;

use App\Models\Universidad;
use Illuminate\Http\Request;

class UniversidadController extends Controller
{
    public function index()
    {
        $universidades = Universidad::orderBy('nombre')->paginate(12);
        return view('universidades.index', compact('universidades'));
    }
    public function show(Universidad $universidad)
    {
        return view('universidades.show', compact('universidad'));
    }
}
