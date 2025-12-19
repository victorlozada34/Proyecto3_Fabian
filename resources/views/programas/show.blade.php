@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Programa</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $programa->nombre }}</h5>
            <p><strong>Área:</strong> {{ $programa->area->nombre }}</p>
            <a href="{{ route('programas.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection