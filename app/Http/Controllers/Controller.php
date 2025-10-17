<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\response;

class CategoriaController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
  /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validacion de datos de entrada
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,'.$categoria->id,
            'descripcion' => 'nullable|string',
            'activa' => 'boolean',
        ]);

        categoria->update($data);
        return response()->json($categoria);
            //crear registro de la table de la base de datos
$categoria = Categoria::create($data);
    
            return response()->json($categoria, \Illuminate\Http\Response::HTTP_CREATED);


    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

  /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
