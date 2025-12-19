<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    // Laravel asume por defecto que la tabla es 'instructors', 
    // aquí se fuerza a que busque la tabla 'instructores' en español.
    protected $table = 'instructores';

    protected $fillable = ['nombre','apellido','documento','correo','telefono'];

    /**
     * Relación Uno a Muchos.
     * Un instructor puede estar a cargo de varias áreas (ej. Coordinador de varias áreas).
     * Se debe indicar la llave foránea 'instructor_id' que existe en la tabla áreas.
     */
    public function areascargo()
    {
        return $this->hasMany(Area::class, 'instructor_id');
    }
}