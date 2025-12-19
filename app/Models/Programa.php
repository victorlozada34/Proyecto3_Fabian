<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $fillable = ['nombre','area_id'];

    /**
     * Relación Inversa.
     * El programa de formación pertenece obligatoriamente a un Área académica.
     */
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Relación Uno a Muchos.
     * Un programa (ej. Diseño Gráfico) tiene varios Cursos (grupos de estudiantes/fichas).
     */
    public function curso()
    {
        return $this->hasMany(Curso::class);
    }
}