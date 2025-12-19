<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Centro extends Model
{
    // Define los campos que Laravel permite llenar masivamente (vía array)
    protected $fillable = ['nombre'];

    /**
     * Relación Uno a Muchos (One-to-Many).
     * Un Centro de formación puede contener múltiples Sedes físicas.
     */
    public function sedes()
    {
        return $this->hasMany(Sede::class);
    }
}