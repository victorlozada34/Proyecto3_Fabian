@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Instructor</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $instructore->nombre }} {{ $instructore->apellido }}</h5>
            <p><strong>Documento:</strong> {{ $instructore->documento }}</p>
            <p><strong>Correo:</strong> {{ $instructore->correo }}</p>
            <p><strong>Teléfono:</strong> {{ $instructore->telefono ?: 'No especificado' }}</p>
            <a href="{{ route('instructores.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection