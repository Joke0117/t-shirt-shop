<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Camiseta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Exception;

class CamisetaController extends Controller
{
    public function index()
    {
        try {
            $camisetas = Product::where('productable_type', Camiseta::class)
                ->with(['productable', 'category'])
                ->latest()
                ->get();

            // Ajustar categoría “Sin categoría” si la categoría está desactivada
            $camisetas->transform(function ($product) {
                $product->category_name = ($product->category && $product->category->is_active)
                    ? $product->category->name
                    : 'Sin categoría';
                return $product;
            });

            return request()->wantsJson()
                ? response()->json($camisetas, 200)
                : view('camisetas.index', compact('camisetas'));
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener camisetas',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $product = Product::with(['productable', 'category'])->findOrFail($id);

            return response()->json([
                'id'            => $product->id,
                'name'          => $product->name,
                'description'   => $product->description,
                'price'         => $product->price,
                'stock'         => $product->stock,
                'talla'         => $product->talla,
                'category_id'   => $product->category_id ?? null,
                'category_name' => ($product->category && $product->category->is_active)
                                    ? $product->category->name
                                    : 'Sin categoría',
                'image_path'    => $product->image_path,
                'equipo'        => $product->productable->equipo ?? '',
                'is_active'     => $product->is_active,
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Camiseta no encontrada'
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al buscar la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'        => 'required|string|max:255|unique:products,name',
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'talla'       => 'required|string|max:50',
                'category_id' => 'nullable|exists:categories,id',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $imagePath = $request->hasFile('image')
                ? $request->file('image')->store('camisetas', 'public')
                : null;

            // Guardar en tabla camisetas
            $newCamiseta = Camiseta::create([
                'name'        => $validated['name'],
                'equipo'      => $request->equipo ?? '',
                'precio'      => $validated['price'],
                'talla'       => $validated['talla'],
                'stock'       => $validated['stock'],
                'imagen_path' => $imagePath,
                'is_active'   => true
            ]);

            // Guardar en tabla products
            $newProduct = Product::create([
                'slug'             => Str::slug($validated['name'] . '-' . uniqid()),
                'name'             => $validated['name'],
                'description'      => $validated['description'] ?? null,
                'price'            => $validated['price'],
                'stock'            => $validated['stock'],
                'talla'            => $validated['talla'],
                'image_path'       => $imagePath,
                'category_id'      => $validated['category_id'] ?? null,
                'is_active'        => true,
                'productable_id'   => $newCamiseta->id,
                'productable_type' => Camiseta::class,
            ]);

            return response()->json([
                'message'  => 'Camiseta creada correctamente ✅',
                'camiseta' => $newProduct
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al crear la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::with('productable')->findOrFail($id);
            $camiseta = $product->productable;

            $validated = $request->validate([
                'name'        => 'required|string|max:255|unique:products,name,' . $product->id,
                'description' => 'nullable|string',
                'price'       => 'required|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'talla'       => 'required|string|max:50',
                'category_id' => 'nullable|exists:categories,id',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $imagePath = $request->hasFile('image')
                ? $request->file('image')->store('camisetas', 'public')
                : $product->image_path;

            // Actualizar en camisetas
            if ($camiseta instanceof Camiseta) {
                $camiseta->update([
                    'name'        => $validated['name'],
                    'equipo'      => $request->equipo ?? '',
                    'precio'      => $validated['price'],
                    'talla'       => $validated['talla'],
                    'stock'       => $validated['stock'],
                    'imagen_path' => $imagePath,
                ]);
            }

            // Actualizar en products
            $product->update([
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price'       => $validated['price'],
                'stock'       => $validated['stock'],
                'talla'       => $validated['talla'],
                'image_path'  => $imagePath,
                'category_id' => $validated['category_id'] ?? null,
            ]);

            return response()->json([
                'message'  => 'Camiseta actualizada correctamente ✨',
                'camiseta' => $product
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Camiseta no encontrada'
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Errores de validación',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activar / Desactivar camiseta
     */
    public function toggleActive($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->is_active = !$product->is_active;
            $product->save();

            return response()->json([
                'success'   => true,
                'message'   => $product->is_active
                    ? 'Camiseta activada ✅'
                    : 'Camiseta desactivada 🚫',
                'is_active' => $product->is_active,
                'camiseta'  => $product
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado de la camiseta',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}