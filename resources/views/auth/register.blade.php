@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Crear cuenta</h1>

        <form method="POST" action="/registrarse" class="form">
            @csrf

            <div class="form-group">
                <label for="name">Nombre</label>
                <input id="name" class="input" type="text" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" class="input" type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required>
            </div>

            <div class="form-group">
                <button class="btn btn-primary" type="submit">Registrarse</button>
            </div>
        </form>
    </div>
@endsection
