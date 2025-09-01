@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
    <h1 class="text-xl font-bold mb-4">Crear Producto</h1>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Nombre</label>
            <input type="text" name="name" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Descripción</label>
            <textarea name="description" class="w-full border rounded p-2"></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Precio</label>
            <input type="number" name="price" step="0.01" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Stock</label>
            <input type="number" name="stock" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Categoría</label>
            <select name="category_id" class="w-full border rounded p-2" required>
                <option value="">Seleccionar...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Imagen</label>
            <input type="file" name="image" class="w-full border p-2">
        </div>

        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Guardar</button>
        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-300 rounded">Cancelar</a>
    </form>
</div>
@endsection
