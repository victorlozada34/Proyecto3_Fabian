@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Curso</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $curso->nombre }}</h5>
            <p><strong>Programa:</strong> {{ $curso->programa->nombre }}</p>
            <a href="{{ route('cursos.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection