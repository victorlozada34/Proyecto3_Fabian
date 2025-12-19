@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles del Aprendiz</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $aprendiz->nombre }} {{ $aprendiz->apellido }}</h5>
            <p><strong>Documento:</strong> {{ $aprendiz->documento }}</p>
            <p><strong>Curso:</strong> {{ $aprendiz->curso->nombre }}</p>
            <a href="{{ route('aprendices.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection