@extends('layouts.app')

@section('content')
<div class="container py-6">
    <h1 class="text-2xl font-bold mb-4">👕 Detalle de Camiseta</h1>

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-2">{{ $camiseta->name }}</h2>
        <p class="text-gray-600 mb-4">{{ $camiseta->description ?? 'Sin descripción' }}</p>

        <ul class="space-y-2">
            <li><strong>Equipo:</strong> {{ $camiseta->productable->equipo ?? '-' }}</li>
            <li><strong>Precio:</strong> ${{ number_format($camiseta->productable->precio ?? 0, 0, ',', '.') }}</li>
            <li><strong>Talla:</strong> {{ $camiseta->productable->talla ?? '-' }}</li>
            <li><strong>Stock:</strong> {{ $camiseta->productable->stock ?? 0 }}</li>
            <li><strong>Categoría:</strong> {{ $camiseta->category->name ?? '-' }}</li>
        </ul>

        @if($camiseta->image_path)
            <div class="mt-4">
                <img src="{{ asset('storage/' . $camiseta->image_path) }}" 
                     alt="{{ $camiseta->name }}" 
                     class="w-48 rounded shadow">
            </div>
        @endif
    </div>

    <div class="mt-6 flex space-x-3">
        <a href="{{ route('camisetas.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
           ⬅ Volver
        </a>
        <a href="{{ route('camisetas.edit', $camiseta) }}" 
           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
           ✏ Editar
        </a>
    </div>
</div>
@endsection