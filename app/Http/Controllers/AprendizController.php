<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use App\Models\Curso;
use Illuminate\Http\Request;

class AprendizController extends Controller
{
    /**
     * Lista a todos los aprendices junto con el nombre del curso en el que están.
     */
    public function index() {
        $aprendices = Aprendiz::with('curso')->get();
        return view('aprendices.index', compact('aprendices'));
    }

    public function create() {
        $cursos = Curso::all();
        return view('aprendices.create', compact('cursos'));
    }

    /**
     * Valida que el documento sea único, ya que no puede haber dos personas con el mismo ID.
     */
    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|unique:aprendices',
            'curso_id' => 'required|exists:cursos,id'
        ]);
        Aprendiz::create($request->all());
        return redirect()->route('aprendices.index');
    }

    public function show(Aprendiz $aprendiz) {
        return view('aprendices.show', compact('aprendiz'));
    }

    public function edit(Aprendiz $aprendiz) {
        $cursos = Curso::all();
        return view('aprendices.edit', compact('aprendiz', 'cursos'));
    }

    /**
     * Al actualizar, se permite que el documento sea el mismo del registro actual, 
     * pero no uno que ya pertenezca a OTRO aprendiz.
     */
    public function update(Request $request, Aprendiz $aprendiz) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|unique:aprendices,documento,'.$aprendiz->id,
            'curso_id' => 'required|exists:cursos,id'
        ]);
        $aprendiz->update($request->all());
        return redirect()->route('aprendices.index');
    }

    /**
     * Elimina el registro del aprendiz. Normalmente los aprendices no tienen 
     * dependencias hacia abajo, por lo que se borran directamente.
     */
    public function destroy(Aprendiz $aprendiz) {
        $aprendiz->delete();
        return redirect()->route('aprendices.index');
    }
}