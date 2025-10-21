<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role', // 1=student, 3=admin
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'integer',
        ];
    }

    // Relación: proyectos propios
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'user_id');
    }

    // Relación: grupos a los que pertenece
    public function grupos()
    {
        return $this->belongsToMany(GrupoTrabajo::class, 'grupo_trabajo_user', 'user_id', 'grupo_trabajo_id');
    }

    // Relación: calificaciones hechas por el usuario
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class, 'user_id');
    }
}
