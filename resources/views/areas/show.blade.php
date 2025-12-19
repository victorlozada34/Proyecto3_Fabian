@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Área</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $area->nombre }}</h5>
            <p><strong>Sede:</strong> {{ $area->sede->nombre }}</p>
            <p><strong>Instructor:</strong> {{ $area->instructor ? $area->instructor->nombre . ' ' . $area->instructor->apellido : 'Sin asignar' }}</p>
            <a href="{{ route('areas.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection