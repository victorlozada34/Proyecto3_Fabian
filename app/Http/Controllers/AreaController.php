<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Sede;
use App\Models\Instructor;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /**
     * Carga las relaciones 'sede' e 'instructor' simultáneamente.
     */
    public function index() {
        $areas = Area::with(['sede', 'instructor'])->get();
        return view('areas.index', compact('areas'));
    }

    /**
     * Para crear un área, se requieren todas las sedes y todos los instructores disponibles.
     */
    public function create() {
        $sedes = Sede::all();
        $instructores = Instructor::all();
        return view('areas.create', compact('sedes', 'instructores'));
    }

    /**
     * 'instructor_id' es 'nullable' porque un área podría no tener un instructor 
     * asignado de inmediato.
     */
    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'sede_id' => 'required|exists:sedes,id',
            'instructor_id' => 'nullable|exists:instructores,id'
        ]);
        Area::create($request->all());
        return redirect()->route('areas.index');
    }

    public function show(Area $area) {
        return view('areas.show', compact('area'));
    }

    public function edit(Area $area) {
        $sedes = Sede::all();
        $instructores = Instructor::all();
        return view('areas.edit', compact('area', 'sedes', 'instructores'));
    }

    public function update(Request $request, Area $area) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'sede_id' => 'required|exists:sedes,id',
            'instructor_id' => 'nullable|exists:instructores,id'
        ]);
        $area->update($request->all());
        return redirect()->route('areas.index');
    }

    /**
     * Validación de seguridad: No borra el área si hay programas de formación 
     * que dependan de ella.
     */
    public function destroy(Area $area) {
        if ($area->programa()->count() > 0) return back()->withErrors('Tiene programas.');
        $area->delete();
        return redirect()->route('areas.index');
    }
}