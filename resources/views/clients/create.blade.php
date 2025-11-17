@extends('layouts.app')

@section('title', 'Registro de Clientes')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Registro de Clientes</h1>

        <form method="POST" action="{{ route('clientes.store') }}" class="form">
            @csrf

            <div class="form-group">
                <label for="nombres">Nombres</label>
                <input id="nombres" name="nombres" class="input" type="text" value="{{ old('nombres') }}" required>
            </div>

            <div class="form-group">
                <label for="apellidos">Apellidos</label>
                <input id="apellidos" name="apellidos" class="input" type="text" value="{{ old('apellidos') }}" required>
            </div>

            <div class="form-row" style="gap:12px">
                <div style="flex:1">
                    <label for="dpi">DPI</label>
                    <input id="dpi" name="dpi" class="input" type="text" value="{{ old('dpi') }}">
                </div>

                <div style="flex:1">
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input id="fecha_nacimiento" name="fecha_nacimiento" class="input" type="date" value="{{ old('fecha_nacimiento') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" class="input" type="text" value="{{ old('telefono') }}">
            </div>

            <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" class="input" style="min-height:80px">{{ old('direccion') }}</textarea>
            </div>

            <div class="form-row space-between">
                <a href="/" class="btn" style="text-decoration:none">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
@endsection
