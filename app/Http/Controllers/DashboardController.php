<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Sorteo;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalClientes = Cliente::count();
        $totalSorteos = Sorteo::count();
        $totalApostadasHoy = Venta::whereDate('fecha', today())->sum('monto');
        $totalVentas = Venta::sum('monto');

        // Datos para gráfico de apuestas por día (últimos 7 días)
        $apostasPorDia = [];
        $diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sab', 'Dom'];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i)->toDateString();
            $total = Venta::whereDate('fecha', $fecha)->sum('monto');
            $apostasPorDia[] = (int) $total;
        }

        // Datos para gráfico de ventas por sorteo
        // Obtener totales por tipo de sorteo desde la tabla de ventas
        $ventasPorTipo = DB::table('ventas as v')
            ->join('sorteos as s', 's.id', '=', 'v.sorteo_id')
            ->select('s.tipo_sorteo', DB::raw('SUM(v.monto) as total'))
            ->groupBy('s.tipo_sorteo')
            ->get();

        $sorteoNames = $ventasPorTipo->pluck('tipo_sorteo')->toArray();
        $sorteosData = $ventasPorTipo->pluck('total')->map(fn($val) => (int)$val)->toArray();

        // Si no hay datos, usar valores de ejemplo
        if (empty($sorteoNames)) {
            $sorteoNames = ['La Santa', 'La Rifa', 'El Sorteo'];
            $sorteosData = [1200, 1900, 2500];
        }

        return view('dashboard', compact(
            'totalClientes',
            'totalSorteos',
            'totalApostadasHoy',
            'totalVentas',
            'apostasPorDia',
            'diasSemana',
            'sorteoNames',
            'sorteosData'
        ));
    }
}
