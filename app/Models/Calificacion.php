<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    use HasFactory;
    protected $table = 'calificaciones';
    protected $fillable = [
        'proyecto_id', 'user_id', 'valor', 'comentario',
    ];
    public function proyecto() {
        return $this->belongsTo(Proyecto::class);
    }
    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
