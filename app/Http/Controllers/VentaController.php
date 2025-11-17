<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Cliente;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('cliente')->latest()->paginate(15);
        $clientes = Cliente::orderBy('nombres')->get();
        return view('ventas.index', compact('ventas', 'clientes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'required|exists:registro_clientes,id',
            'monto' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'fecha' => 'required|date',
        ]);

        Venta::create($data);

        return redirect()->route('ventas.index')->with('status', 'Venta registrada correctamente.');
    }
}
