@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
    <h1 class="text-xl font-bold mb-4">Editar Producto</h1>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold">Nombre</label>
            <input type="text" name="name" class="w-full border rounded p-2" value="{{ $product->name }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Descripción</label>
            <textarea name="description" class="w-full border rounded p-2">{{ $product->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Precio</label>
            <input type="number" name="price" step="0.01" class="w-full border rounded p-2" value="{{ $product->price }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Stock</label>
            <input type="number" name="stock" class="w-full border rounded p-2" value="{{ $product->stock }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Categoría</label>
            <select name="category_id" class="w-full border rounded p-2" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @if($cat->id == $product->category_id) selected @endif>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold">Imagen actual</label>
            @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" class="h-16 mb-2">
            @else
                <span class="text-gray-400">Sin imagen</span>
            @endif
            <input type="file" name="image" class="w-full border p-2">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-300 rounded">Cancelar</a>
    </form>
</div>
@endsection
