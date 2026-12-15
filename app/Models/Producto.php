<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Producto: representa la tabla "productos" en la base de datos panlogic_db.
 */
class Producto extends Model
{
    // Nombre explícito de la tabla en MySQL
    protected $table = 'productos';

    /**
     * Campos permitidos para asignación masiva (create y update).
     */
    protected $fillable = [
        'nombre',
        'categoria',
        'precio_compra',
        'precio_venta',
        'stock',
    ];

    /**
     * Conversión de tipos de datos al leer o escribir registros.
     */
    protected $casts = [
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'stock' => 'integer',
    ];
}
