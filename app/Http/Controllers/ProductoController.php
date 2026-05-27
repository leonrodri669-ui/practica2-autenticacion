<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all()->map(function ($producto) {

            $producto->imagen_url = $producto->imagen
                ? asset('storage/' . $producto->imagen)
                : null;

            return $producto;
        });

        return response()->json($productos);
    }

    public function store(Request $request)
    {
        $request->validate([

            'nombre' => 'required|string',
            'precio' => 'required|numeric',
            'imagen' => 'nullable|image|mimes:jpg,png,webp,jpeg|max:2048',
        ]);

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {

            $data['imagen'] = $request
                ->file('imagen')
                ->store('productos', 'public');
        }

        $producto = Producto::create($data);

        return response()->json([
            'producto' => $producto
        ]);
    }

    public function show(string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {

            return response()->json([
                'message' => 'No encontrado'
            ], 404);
        }

        return response()->json($producto);
    }

    public function update(Request $request, string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {

            return response()->json([
                'message' => 'No encontrado'
            ], 404);
        }

        $producto->update($request->all());

        return response()->json($producto);
    }

    public function destroy(string $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {

            return response()->json([
                'message' => 'No encontrado'
            ], 404);
        }

        $producto->delete();

        return response()->json(null, 204);
    }
}