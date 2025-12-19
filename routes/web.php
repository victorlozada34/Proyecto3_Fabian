<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    CentroController, SedeController, AreaController, 
    ProgramaController, CursoController, InstructorController, AprendizController
};

Route::get('/', function () { return redirect()->route('aprendices.index'); });

Route::resource('centros', CentroController::class);
Route::resource('sedes', SedeController::class);
Route::resource('areas', AreaController::class);
Route::resource('programas', ProgramaController::class);
Route::resource('cursos', CursoController::class);
Route::resource('instructores', InstructorController::class);
Route::resource('aprendices', AprendizController::class);