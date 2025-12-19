<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use Illuminate\Http\Request;

/**
 * Controlador para gestionar los centros de formación.
 * Maneja operaciones CRUD: crear, leer, actualizar y eliminar centros.
 */
class CentroController extends Controller
{
    /**
     * Muestra la lista de todos los centros.
     * withCount('sedes'): Crea un atributo 'sedes_count' en cada objeto para saber 
     * cuántas sedes pertenecen a ese centro sin cargar todos los datos de las sedes.
     */
    public function index() {
        $centros = Centro::withCount('sedes')->get();
        return view('centros.index', compact('centros'));
    }

    /**
     * Retorna la vista con el formulario para registrar un nuevo centro.
     */
    public function create() {
        return view('centros.create');
    }

    /**
     * Procesa el guardado del nuevo centro.
     * unique:centros: Evita que existan dos centros con el mismo nombre en la tabla.
     * only('nombre'): Por seguridad, solo permite que el campo 'nombre' pase al modelo.
     */
    public function store(Request $request) {
        $request->validate(['nombre' => 'required|string|max:100|unique:centros']);
        Centro::create($request->only('nombre'));
        return redirect()->route('centros.index')->with('success', 'Centro creado.');
    }

    /**
     * Muestra el formulario de edición. 
     * Recibe el objeto $centro automáticamente gracias al "Route Model Binding" de Laravel.
     */
    public function edit(Centro $centro) {
        return view('centros.edit', compact('centro'));
    }

    /**
     * Actualiza el nombre del centro.
     * La validación unique excluye el ID actual para permitir guardar si el nombre no cambió.
     */
    public function update(Request $request, Centro $centro) {
        $request->validate(['nombre' => 'required|string|max:100|unique:centros,nombre,'.$centro->id]);
        $centro->update($request->only('nombre'));
        return redirect()->route('centros.index')->with('success', 'Centro actualizado.');
    }

    /**
     * Elimina el registro.
     * IMPORTANTE: Antes de borrar, verifica si tiene sedes asociadas para no dejar 
     * registros huérfanos en la base de datos (Integridad Referencial).
     */
    public function destroy(Centro $centro) {
        if ($centro->sedes()->count() > 0) {
            return back()->withErrors('No se puede eliminar: tiene sedes asociadas.');
        }
        $centro->delete();
        return redirect()->route('centros.index');
    }
}