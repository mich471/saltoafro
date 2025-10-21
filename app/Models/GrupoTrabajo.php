<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupoTrabajo extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre', 'descripcion',
    ];
    public function estudiantes() {
        return $this->belongsToMany(User::class, 'grupo_trabajo_user', 'grupo_trabajo_id', 'user_id');
    }
}
