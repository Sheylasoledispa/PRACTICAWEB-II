<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Response;

class ProductoController //manejar todas las operaciones CRUD (Crear, Leer, Actualizar, Eliminar)
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Producto::query()
->with('categoria') // relación con la categoría
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
    $data = $request->validate([
        'nombre' => 'required|string|max:255|unique:productos',
        'sku' => 'required|string|max:255|unique:productos',
        'precio' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'categoria_id' => 'required|exists:categorias,id',
        'activo' => 'boolean',
    ]);

    $producto = Producto::create($data);

    return response()->json($producto, Response::HTTP_CREATED);
    }

    /**
     * Muestra un producto específico (con su categoría).
     */
    public function show(string $id) //Muestra los datos de un producto específico
   {
        $producto = Producto::with('categoria')->findOrFail($id); //findorfail busca el producto por su ID; si no lo encuentra, lanza un error 404 automáticamente
        return response()->json($producto);
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:productos,nombre,' . $producto->id,
            'sku' => 'required|string|max:255|unique:productos',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'activo' => 'boolean',
        ]);

        $producto->update($data);
        return response()->json($producto);
    }
  /**
     * Elimina un producto.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}