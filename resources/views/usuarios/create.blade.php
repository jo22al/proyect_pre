@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Crear Usuario</h1>

        <form method="POST" action="{{ route('usuarios.store') }}" class="form">
            @csrf

            <div class="form-group">
                <label for="name">Nombre</label>
                <input id="name" name="name" class="input" type="text" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" class="input" type="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" name="password" class="input" type="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <input id="password_confirmation" name="password_confirmation" class="input" type="password" required>
            </div>

            <div class="form-row space-between">
                <a href="{{ route('usuarios.index') }}" class="btn" style="text-decoration:none">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
@endsection
