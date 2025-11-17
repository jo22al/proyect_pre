<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'sorteo_id',
        'monto',
        'descripcion',
        'fecha',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function sorteo()
    {
        return $this->belongsTo(Sorteo::class);
    }
}
