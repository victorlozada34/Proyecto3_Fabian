<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    // Atributos que se pueden guardar mediante Area::create() o update()
    protected $fillable = ['nombre','sede_id','instructor_id'];

    /**
     * Relación Inversa.
     * El área está ubicada físicamente dentro de una Sede específica.
     */
    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    /**
     * Relación Uno a Muchos.
     * Un Área (ej. Sistemas) puede tener varios Programas de formación (ej. ADSO, Programación).
     */
    public function programa()
    {
        return $this->hasMany(Programa::class);
    }

    /**
     * Relación Inversa.
     * Un Área puede tener un Instructor asignado como líder.
     * Se especifica 'instructor_id' porque el nombre del método no coincide con el modelo.
     */
    public function instructor()
    {
        return $this->belongsTo(Instructor::class, 'instructor_id');
    }
}