<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;
    protected $fillable = [
        'titulo', 'descripcion', 'user_id', 'grupo_trabajo_id', 'archivo',
    ];
    public function estudiante() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function grupoTrabajo() {
        return $this->belongsTo(GrupoTrabajo::class);
    }
    public function calificaciones() {
        return $this->hasMany(Calificacion::class);
    }
}
