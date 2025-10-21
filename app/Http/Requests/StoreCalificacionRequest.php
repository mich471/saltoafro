<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalificacionRequest extends FormRequest
{
    public function authorize()
    {
    return \Illuminate\Support\Facades\Auth::check();
    }
    public function rules()
    {
        return [
            'valor' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:1000',
        ];
    }
}
