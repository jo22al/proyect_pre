<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sorteo;
use App\Models\Cliente;

class SorteoController extends Controller
{
    public function index()
    {
        $sorteos = Sorteo::with('cliente')->orderByDesc('fecha')->get();
        $clientes = Cliente::orderBy('nombres')->get();
        return view('sorteos.index', compact('sorteos', 'clientes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha' => 'required|date',
            'tipo_sorteo' => 'required|string|max:255',
            'numero_ganador' => 'nullable|string|max:255',
            'cliente_id' => 'nullable|exists:registro_clientes,id',
        ]);

        Sorteo::create($data);

        return redirect()->route('sorteos.index')->with('status', 'Sorteo guardado correctamente.');
    }
}
