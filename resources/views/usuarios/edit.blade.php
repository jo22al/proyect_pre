@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Editar Usuario</h1>

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre</label>
                <input id="name" name="name" class="input" type="text" value="{{ old('name', $usuario->name) }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" class="input" type="email" value="{{ old('email', $usuario->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                <input id="password" name="password" class="input" type="password">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <input id="password_confirmation" name="password_confirmation" class="input" type="password">
            </div>

            <div class="form-row space-between">
                <a href="{{ route('usuarios.index') }}" class="btn" style="text-decoration:none">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
@endsection
