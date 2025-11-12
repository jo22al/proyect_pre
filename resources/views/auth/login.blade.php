@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Iniciar sesión</h1>

        <form method="POST" action="/inicio-sesion" class="form">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" class="input" type="password" name="password" required>
            </div>

            <div class="form-row space-between">
                <label class="checkbox"><input type="checkbox" name="remember"> Recuérdame</label>
                <a class="link" href="/recuperar-contrasena">¿Olvidaste tu contraseña?</a>
            </div>

            <div class="form-group">
                <button class="btn btn-primary" type="submit">Iniciar sesión</button>
            </div>
        </form>
    </div>
@endsection
