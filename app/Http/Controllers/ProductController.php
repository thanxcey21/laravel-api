<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::all());
    }
    public function store(Request $r)
    {
        $p = Product::create($r->all());
        return response()->json($p, 201);
    }
    public function update(Request $r, $id)
    {
        $p = Product::findOrFail($id);
        $p->update($r->all());
        return response()->json($p);
    }
    public function patch(Request $r, $id)
    {
        $p = Product::findOrFail($id);
        $p->update($r->only(['name', 'price', 'stock']));
        return response()->json($p);
    }
    public function destroy($id)
    {
        Product::destroy($id);
        return response()->json(['message' => 'deleted']);
    }
}
