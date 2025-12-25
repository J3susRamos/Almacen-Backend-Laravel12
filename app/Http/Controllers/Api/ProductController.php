<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;

class ProductController extends Controller
{
    //Listar
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    //Crear
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return response()->json($product, 201);
    }

    //buscar
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    //Buscar por nombres
    public function search (StoreProductRequest $request)
    {
        $name = $request->input('name');
        $products = Product::where('name', 'like', '%' . $name . '%')->get();
        return response()->json($products);
    }
    
    //Editar
    public function update(StoreProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->validated());
        return response()->json($product);
    }

    //Eliminar
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }


}
