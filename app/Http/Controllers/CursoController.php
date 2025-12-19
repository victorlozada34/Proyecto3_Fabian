<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Programa;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index() {
        $cursos = Curso::with('programa')->get();
        return view('cursos.index', compact('cursos'));
    }

    public function create() {
        $programas = Programa::all();
        return view('cursos.create', compact('programas'));
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required|string|max:100', 'programa_id' => 'required|exists:programas,id']);
        Curso::create($request->all());
        return redirect()->route('cursos.index');
    }

    public function show(Curso $curso) {
        return view('cursos.show', compact('curso'));
    }

    public function edit(Curso $curso) {
        $programas = Programa::all();
        return view('cursos.edit', compact('curso', 'programas'));
    }

    public function update(Request $request, Curso $curso) {
        $request->validate(['nombre' => 'required|string|max:100', 'programa_id' => 'required|exists:programas,id']);
        $curso->update($request->all());
        return redirect()->route('cursos.index');
    }

    /**
     * No permite eliminar un curso si ya tiene aprendices matriculados.
     */
    public function destroy(Curso $curso) {
        if ($curso->aprendices()->count() > 0) return back()->withErrors('Tiene aprendices asociados.');
        $curso->delete();
        return redirect()->route('cursos.index');
    }
}