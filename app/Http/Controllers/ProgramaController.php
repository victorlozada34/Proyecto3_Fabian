<?php

namespace App\Http\Controllers;

use App\Models\Programa;
use App\Models\Area;
use Illuminate\Http\Request;

class ProgramaController extends Controller
{
    /**
     * Lista los programas mostrando a qué área pertenecen.
     */
    public function index() {
        $programas = Programa::with('area')->get();
        return view('programas.index', compact('programas'));
    }

    /**
     * Obtiene todas las áreas para poder asignar el programa a una.
     */
    public function create() {
        $areas = Area::all();
        return view('programas.create', compact('areas'));
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required|string|max:100', 'area_id' => 'required|exists:areas,id']);
        Programa::create($request->all());
        return redirect()->route('programas.index');
    }

    public function show(Programa $programa) {
        return view('programas.show', compact('programa'));
    }

    public function edit(Programa $programa) {
        $areas = Area::all();
        return view('programas.edit', compact('programa', 'areas'));
    }

    public function update(Request $request, Programa $programa) {
        $request->validate(['nombre' => 'required|string|max:100', 'area_id' => 'required|exists:areas,id']);
        $programa->update($request->all());
        return redirect()->route('programas.index');
    }

    /**
     * Verifica si existen Cursos (grupos) abiertos de este programa antes de eliminar.
     */
    public function destroy(Programa $programa) {
        if ($programa->curso()->count() > 0) return back()->withErrors('Tiene cursos asociados.');
        $programa->delete();
        return redirect()->route('programas.index');
    }
}