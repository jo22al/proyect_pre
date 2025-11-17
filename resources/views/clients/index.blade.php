@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h2 style="margin:0">Clientes</h2>
            <a href="{{ route('clientes.create') }}" class="btn btn-primary">Agregar Cliente</a>
        </div>

        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="text-align:left;background:#f3f4f6">
                    <th style="padding:8px;border:1px solid #e5e7eb">Nombres</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Apellidos</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">DPI</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Teléfono</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Fecha de Nacimiento</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $cliente->nombres }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $cliente->apellidos }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $cliente->dpi }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $cliente->telefono }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $cliente->fecha_nacimiento ? $cliente->fecha_nacimiento->format('d/m/Y') : '' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:12px;color:var(--muted);text-align:center">No hay clientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px">
            {{ $clientes->links() }}
        </div>
    </div>
@endsection
