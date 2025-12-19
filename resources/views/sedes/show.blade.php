@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalles de la Sede</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $sede->nombre }}</h5>
            <p><strong>Centro:</strong> {{ $sede->centro->nombre }}</p>
            <a href="{{ route('sedes.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection