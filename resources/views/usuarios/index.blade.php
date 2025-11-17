@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h2 style="margin:0">Usuarios</h2>
            <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Agregar Usuario</a>
        </div>

        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="text-align:left;background:#f3f4f6">
                    <th style="padding:8px;border:1px solid #e5e7eb">Nombre</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Email</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $usuario)
                    <tr>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $usuario->name }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $usuario->email }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">
                            <a href="{{ route('usuarios.edit', $usuario) }}" class="link">Editar</a>
                            |
                            <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link" style="background:none;border:none;cursor:pointer;color:var(--danger)">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding:12px;color:var(--muted);text-align:center">No hay usuarios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px">
            {{ $usuarios->links() }}
        </div>
    </div>
@endsection
