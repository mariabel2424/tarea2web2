<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;


class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return Producto::query()
        ->withCount('categoria')
        ->orderby('id',  'desc')
        ->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar la data que nos envia el cliente del frontend
        $data = $request->validate([ 
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:productos,sku',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);
        //Agregar registros a la tabla categorias
        $producto = Producto::create($data);
        //devolver una respuesta al cliente
        return response()->json($producto);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return $producto->load('categoria');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
         $data = $request->validate([ 
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:productos,sku',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);
        $producto->update($data);

        return response()->json($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //
        $producto->delete();
        return response()->json(['message' => 'Producto eliminada correctamente'], 200);
    }
}
