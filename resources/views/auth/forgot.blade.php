@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
    <div class="card form-card">
        <h1 class="form-title">Recuperar contraseña</h1>

        <form method="POST" action="/recuperar-contrasena" class="form">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <button class="btn" type="submit">Enviar enlace de recuperación</button>
            </div>
        </form>
    </div>
@endsection
