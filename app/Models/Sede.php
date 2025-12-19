<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    // campos permitidos para asignación masiva
    protected $fillable = ['nombre','centro_id'];

    /**
     * Relación Inversa (Many-to-One).
     * Indica que cada Sede pertenece a un único Centro de formación.
     */
    public function centro()
    {
        return $this->belongsTo(Centro::class);
    }

    /**
     * Relación Uno a Muchos.
     * Una Sede física puede tener diversas Áreas encargadas de diferentes temas.
     */
    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}