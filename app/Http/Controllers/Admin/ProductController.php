<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        Product::create($data);
        return redirect()->route('productos.index')->with('success','Producto creado');
    }

    public function edit(Product $producto)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', ['product' => $producto, 'categories' => $categories]);
    }

    public function update(Request $request, Product $producto)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            if ($producto->image_path) Storage::disk('public')->delete($producto->image_path);
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        $producto->update($data);
        return redirect()->route('productos.index')->with('success','Producto actualizado');
    }

    public function destroy(Product $producto)
    {
        if ($producto->image_path) Storage::disk('public')->delete($producto->image_path);
        $producto->delete();
        return back()->with('success','Producto eliminado');
    }
}