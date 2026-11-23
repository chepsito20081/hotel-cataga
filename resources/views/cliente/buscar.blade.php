@extends('layouts.app')
@section('titulo', 'Buscar habitación')
@section('contenido')
<div class="card shadow-sm" style="max-width:480px">
    <div class="card-body">
        <h4 class="mb-3">Selecciona tus fechas</h4>
        <form method="POST" action="{{ route('cliente.buscar.post') }}">
            @csrf
            <label class="form-label">Check-in</label>
            <input type="date" name="fechaCheckIn" min="{{ now()->toDateString() }}" value="{{ old('fechaCheckIn') }}" class="form-control mb-3" required>
            <label class="form-label">Check-out</label>
            <input type="date" name="fechaCheckOut" min="{{ now()->addDay()->toDateString() }}" value="{{ old('fechaCheckOut') }}" class="form-control mb-3" required>
            <button class="btn btn-dark">Buscar habitaciones</button>
        </form>
    </div>
</div>
@endsection
