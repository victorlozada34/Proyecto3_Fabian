<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = ['nombre','programa_id'];

    /**
     * Relación Inversa.
     * El curso (la ficha de formación) depende de un Programa académico.
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }   

    /**
     * Relación Uno a Muchos.
     * Un curso contiene a muchos Aprendices matriculados en él.
     */
    public function aprendices()
    {
        return $this->hasMany(Aprendiz::class);
    }
}