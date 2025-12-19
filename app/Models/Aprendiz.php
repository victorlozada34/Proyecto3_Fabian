<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprendiz extends Model
{
    // Se define el nombre de la tabla manualmente para evitar errores de pluralización en inglés.
    protected $table = 'aprendices';

    protected $fillable = ['nombre', 'apellido', 'documento', 'curso_id'];

    /**
     * Relación Inversa.
     * El aprendiz está vinculado a un único Curso o grupo.
     */
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}