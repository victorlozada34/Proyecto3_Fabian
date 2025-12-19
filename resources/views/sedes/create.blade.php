@extends('layouts.app')
@section('content')
<h3>Nueva Sede</h3>
<form action="{{ route('sedes.store') }}" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre de la sede" class="form-control mb-2" required>
    <select name="centro_id" class="form-control mb-2" required>
        @foreach($centros as $centro)
            <option value="{{ $centro->id }}">{{ $centro->nombre }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
@endsection