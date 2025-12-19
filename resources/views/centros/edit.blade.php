@extends('layouts.app')
@section('content')
<h3>Editar Centro</h3>
<form action="{{ route('centros.update', $centro) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="nombre" value="{{ $centro->nombre }}" class="form-control mb-2" required>
    <button type="submit" class="btn btn-success">Actualizar</button>
</form>
@endsection