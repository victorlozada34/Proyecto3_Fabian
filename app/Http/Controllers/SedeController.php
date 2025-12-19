<?php

namespace App\Http\Controllers;

use App\Models\Sede;
use App\Models\Centro;
use Illuminate\Http\Request;

class SedeController extends Controller
{
    /**
     * Lista las sedes cargando la relación 'centro' (Eager Loading) 
     * para evitar hacer una consulta extra por cada sede en la vista.
     */
    public function index() {
        $sedes = Sede::with('centro')->get();
        return view('sedes.index', compact('sedes'));
    }

    /**
     * Muestra la información detallada de una sola sede.
     */
    public function show(Sede $sede) {
        return view('sedes.show', compact('sede'));
    }

    /**
     * Al crear una sede, necesitamos la lista de Centros para llenar un <select> 
     * y poder asociar la sede a un centro existente.
     */
    public function create() {
        $centros = Centro::all();
        return view('sedes.create', compact('centros'));
    }

    /**
     * Valida que el centro_id proporcionado realmente exista en la tabla 'centros'.
     */
    public function store(Request $request) {
        $request->validate(['nombre' => 'required', 'centro_id' => 'required|exists:centros,id']);
        Sede::create($request->all());
        return redirect()->route('sedes.index');
    }

    public function edit(Sede $sede) {
        $centros = Centro::all();
        return view('sedes.edit', compact('sede', 'centros'));
    }

    public function update(Request $request, Sede $sede) {
        $request->validate(['nombre' => 'required', 'centro_id' => 'required|exists:centros,id']);
        $sede->update($request->all());
        return redirect()->route('sedes.index');
    }

    /**
     * No permite borrar la sede si ya tiene áreas de formación registradas en ella.
     */
    public function destroy(Sede $sede) {
        if ($sede->areas()->count() > 0) return back()->withErrors('Tiene áreas asociadas.');
        $sede->delete();
        return redirect()->route('sedes.index');
    }
}