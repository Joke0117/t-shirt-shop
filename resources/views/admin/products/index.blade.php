@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
  <h1 class="text-2xl font-bold">Productos</h1>
  <a class="px-4 py-2 rounded-2xl bg-black text-white" href="{{ route('productos.create') }}">Nuevo producto</a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="w-full min-w-[700px]">
    <thead>
      <tr class="text-left">
        <th class="py-2 px-3">Nombre</th>
        <th class="py-2 px-3">Categoría</th>
        <th class="py-2 px-3">Precio</th>
        <th class="py-2 px-3">Stock</th>
        <th class="py-2 px-3">Activo</th>
        <th class="py-2 px-3">Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($products as $p)
        <tr class="border-t">
          <td class="py-2 px-3">{{ $p->name }}</td>
          <td class="py-2 px-3">{{ $p->category?->name }}</td>
          <td class="py-2 px-3">${{ number_format($p->price,2) }}</td>
          <td class="py-2 px-3">{{ $p->stock }}</td>
          <td class="py-2 px-3">{{ $p->is_active ? 'Sí' : 'No' }}</td>
          <td class="py-2 px-3 space-x-2">
            <a class="underline" href="{{ route('productos.edit',$p) }}">Editar</a>
            <form class="inline" method="POST" action="{{ route('productos.destroy',$p) }}">
              @csrf @method('DELETE')
              <button class="text-red-600 underline">Eliminar</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
