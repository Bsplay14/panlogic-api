<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador ProductoController: gestiona las operaciones CRUD del inventario PanLogic.
 */
class ProductoController extends Controller
{
    /**
     * Consulta y devuelve todos los productos registrados.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Producto::orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * Valida los datos recibidos y crea un nuevo producto en MySQL.
     */
    public function store(Request $request): JsonResponse
    {
        // Validar campos obligatorios y tipos de datos
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => ['required', 'string', 'max:80'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        // Guardar el nuevo registro en la tabla productos
        $producto = Producto::create($validated);

        return response()->json([
            'message' => 'Producto creado correctamente.',
            'data' => $producto,
        ], 201);
    }

    /**
     * Consulta un producto específico por su ID (devuelve 404 si no existe).
     */
    public function show(Producto $producto): JsonResponse
    {
        return response()->json([
            'data' => $producto,
        ]);
    }

    /**
     * Actualiza uno o varios campos de un producto existente.
     */
    public function update(Request $request, Producto $producto): JsonResponse
    {
        // "sometimes" permite actualizar solo los campos enviados en la petición
        $validated = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'categoria' => ['sometimes', 'required', 'string', 'max:80'],
            'precio_compra' => ['sometimes', 'required', 'numeric', 'min:0'],
            'precio_venta' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $producto->update($validated);

        return response()->json([
            'message' => 'Producto actualizado correctamente.',
            'data' => $producto,
        ]);
    }

    /**
     * Elimina un producto por su ID.
     */
    public function destroy(Producto $producto): JsonResponse
    {
        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente.',
        ]);
    }
}
