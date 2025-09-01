<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }
        Category::create($data);
        return redirect()->route('categorias.index')->with('success','Categoría creada');
    }

    public function edit(Category $categoria)
    {
        return view('admin.categories.edit', ['category' => $categoria]);
    }

    public function update(Request $request, Category $categoria)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($categoria->image_path) Storage::disk('public')->delete($categoria->image_path);
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }
        $categoria->update($data);
        return redirect()->route('categorias.index')->with('success','Categoría actualizada');
    }

    public function destroy(Category $categoria)
    {
        if ($categoria->image_path) Storage::disk('public')->delete($categoria->image_path);
        $categoria->delete();
        return back()->with('success','Categoría eliminada');
    }
}