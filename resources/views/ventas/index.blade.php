@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
    <div class="card">
        <h2 style="margin-top:0">Ventas</h2>

        <table style="width:100%;border-collapse:collapse;margin-bottom:16px">
            <thead>
                <tr style="text-align:left;background:#f3f4f6">
                    <th style="padding:8px;border:1px solid #e5e7eb">Fecha</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Cliente</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Monto</th>
                    <th style="padding:8px;border:1px solid #e5e7eb">Descripción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $venta->fecha->format('d/m/Y') }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $venta->cliente ? $venta->cliente->nombres . ' ' . $venta->cliente->apellidos : '' }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">Q{{ number_format($venta->monto, 2) }}</td>
                        <td style="padding:8px;border:1px solid #e5e7eb">{{ $venta->descripcion }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:12px;color:var(--muted)">No hay ventas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <form method="POST" action="{{ route('ventas.store') }}" class="form">
            @csrf
            <h3 style="margin-top:0">Registrar Venta</h3>

            <div class="form-row" style="gap:12px;margin-bottom:12px">
                <div style="flex:1">
                    <label for="fecha">Fecha</label>
                    <input id="fecha" name="fecha" class="input" type="date" value="{{ old('fecha', now()->format('Y-m-d')) }}" required>
                </div>

                <div style="flex:1">
                    <label for="cliente_id">Cliente</label>
                    <select id="cliente_id" name="cliente_id" class="input" required>
                        <option value="">Seleccionar cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}">{{ $cliente->nombres }} {{ $cliente->apellidos }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row" style="gap:12px;margin-bottom:12px">
                <div style="flex:1">
                    <label for="monto">Monto</label>
                    <input id="monto" name="monto" class="input" type="number" step="0.01" min="0" value="{{ old('monto') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="input" style="min-height:60px">{{ old('descripcion') }}</textarea>
            </div>

            <div style="text-align:right">
                <button class="btn btn-primary" type="submit">Guardar Venta</button>
            </div>
        </form>

        @if($ventas->count() > 0)
            <div style="margin-top:32px;padding-top:16px;border-top:1px solid #e5e7eb">
                <h3>Resumen</h3>
                <p><strong>Total Ventas:</strong> Q{{ number_format($ventas->sum('monto'), 2) }}</p>
                <p><strong>Número de Transacciones:</strong> {{ $ventas->count() }}</p>
            </div>
        @endif

        <div style="margin-top:16px">
            {{ $ventas->links() }}
        </div>
    </div>
@endsection
