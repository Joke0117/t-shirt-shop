<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;

class CategoryController extends Controller
{
    /**
     * Listar todas las categorías
     */
    public function index()
    {
        try {
            $categories = Category::latest()->get();

            return request()->wantsJson()
                ? response()->json([
                    'message'    => 'Listado de categorías obtenido correctamente ✅',
                    'categories' => $categories
                ], 200)
                : view('admin.categories.index', compact('categories'));

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al obtener categorías',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear nueva categoría
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
            ]);

            $category = Category::create([
                'name'      => $validated['name'],
                'is_active' => true
            ]);

            return response()->json([
                'success'   => true,
                'message'   => 'Categoría creada correctamente ✅',
                'category'  => $category,
                'closeForm' => true
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la categoría',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar categoría existente
     */
    public function update(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            ]);

            $category->update([
                'name' => $validated['name'],
            ]);

            return response()->json([
                'success'   => true,
                'message'   => 'Categoría actualizada correctamente ✨',
                'category'  => $category,
                'closeForm' => true
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la categoría',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activar / Desactivar categoría
     */
    public function toggleActive($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->is_active = !$category->is_active;
            $category->save();

            // Desasociar camisetas si la categoría se desactiva
            if (!$category->is_active) {
                $category->camisetas()->update(['category_id' => null]);
            }

            return response()->json([
                'success'   => true,
                'message'   => $category->is_active
                    ? 'Categoría activada ✅'
                    : 'Categoría desactivada 🚫',
                'is_active' => $category->is_active,
                'category'  => $category
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado de la categoría',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar categoría
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Categoría eliminada correctamente 🗑️'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la categoría',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}