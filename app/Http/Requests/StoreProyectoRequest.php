<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProyectoRequest extends FormRequest
{
    public function authorize()
    {
    return \Illuminate\Support\Facades\Auth::check();
    }
    public function rules()
    {
        return [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'grupo_trabajo_id' => 'nullable|exists:grupo_trabajos,id',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,zip',
        ];
    }
}
