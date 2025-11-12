@extends('layouts.app')

@section('title', 'Restablecer contraseña')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Restablecer contraseña</h1>

        <form method="POST" action="/restablecer-contrasena" class="form">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Nueva contraseña</label>
                <input id="password" class="input" type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <input id="password_confirmation" class="input" type="password" name="password_confirmation" required>
            </div>

            <div class="form-group">
                <button class="btn btn-primary" type="submit">Restablecer contraseña</button>
            </div>
        </form>
    </div>
@endsection
