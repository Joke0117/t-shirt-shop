<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Guardar producto
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
        ]);

        // slug
        $data['slug'] = Str::slug($data['name']);
        // activo o no
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('productos.index')->with('success', 'Producto creado correctamente');
    }

    // Mostrar formulario de edición
    public function edit(Product $producto)
    {
        $categories = Category::all();
        return view('products.edit', compact('producto', 'categories'));
    }

    // Actualizar producto
    public function update(Request $request, Product $producto)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($producto->image_path) {
                Storage::disk('public')->delete($producto->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    // Eliminar producto
    public function destroy(Product $producto)
    {
        if ($producto->image_path) {
            Storage::disk('public')->delete($producto->image_path);
        }
        $producto->delete();

        return back()->with('success', 'Producto eliminado correctamente');
    }
}