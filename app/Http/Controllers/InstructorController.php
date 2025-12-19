<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index() {
        $instructores = Instructor::all();
        return view('instructores.index', compact('instructores'));
    }

    public function create() {
        return view('instructores.create');
    }

    /**
     * Valida unicidad en documento y correo electrónico.
     */
    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|unique:instructores,documento',
            'correo' => 'required|email|unique:instructores,correo',
            'telefono' => 'nullable|string|max:20'
        ]);
        Instructor::create($request->all());
        return redirect()->route('instructores.index');
    }

    public function show(Instructor $instructore) {
        return view('instructores.show', compact('instructore'));
    }

    public function edit(Instructor $instructore) {
        return view('instructores.edit', compact('instructore'));
    }

    public function update(Request $request, Instructor $instructore) {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'documento' => 'required|string|unique:instructores,documento,'.$instructore->id,
            'correo' => 'required|email|unique:instructores,correo,'.$instructore->id,
            'telefono' => 'nullable|string|max:20'
        ]);
        $instructore->update($request->all());
        return redirect()->route('instructores.index');
    }

    /**
     * Verifica si el instructor es coordinador o encargado de un Área 
     * antes de permitir su eliminación.
     */
    public function destroy(Instructor $instructore) {
        if ($instructore->areascargo()->count() > 0) return back()->withErrors('Tiene áreas a cargo.');
        $instructore->delete();
        return redirect()->route('instructores.index');
    }
}