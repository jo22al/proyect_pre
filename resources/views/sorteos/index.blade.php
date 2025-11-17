@extends('layouts.app')

@section('title', 'Sorteos')

@section('content')
    <div class="card">
        <h2 style="margin-top:0">Sorteo</h2>

        <table style="width:100%;border-collapse:collapse;margin-bottom:16px">
            <thead>
                <tr style="text-align:left;background:#f3f4f6">
                    <th style="padding:8px;border:1px solid #e5e7eb">Fecha</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Tipo de Sorteo</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Número Ganador</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Cliente</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sorteos as $sorteo)
                    <tr>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $sorteo->fecha->format('d/m/Y') }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $sorteo->tipo_sorteo }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $sorteo->numero_ganador }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $sorteo->cliente ? $sorteo->cliente->nombres . ' ' . $sorteo->cliente->apellidos : '' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:12px;color:var(--muted)">No hay sorteos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <form method="POST" action="{{ route('sorteos.store') }}" class="form">
            @csrf
            <div class="form-row" style="gap:12px;margin-bottom:12px">
                <div style="flex:1">
                    <label for="fecha">Fecha</label>
                    <input id="fecha" name="fecha" class="input" type="date" required>
                </div>

                <div style="flex:2">
                    <label for="tipo_sorteo">Tipo de Sorteo</label>
                    <select id="tipo_sorteo" name="tipo_sorteo" class="input" required>
                        <option value="">Seleccionar</option>
                        <option>La Santa</option>
                        <option>El Sorteo</option>
                        <option>Especial</option>
                    </select>
                </div>
            </div>

            <div class="form-row" style="gap:12px;margin-bottom:12px">
                <div style="flex:1">
                    <label for="numero_ganador">Número Ganador</label>
                    <input id="numero_ganador" name="numero_ganador" class="input" type="text">
                </div>

                <div style="flex:1">
                    <label for="cliente_id">Cliente</label>
                    <select id="cliente_id" name="cliente_id" class="input">
                        <option value="">-- Ninguno --</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}">{{ $cliente->nombres }} {{ $cliente->apellidos }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="text-align:right">
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>
@endsection
