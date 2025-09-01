@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
  <div>
    <img class="w-full rounded-2xl bg-gray-100 object-cover aspect-square"
         src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://via.placeholder.com/800?text=Camiseta' }}"
         alt="{{ $product->name }}">
  </div>
  <div>
    <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
    <div class="text-xl mt-2">${{ number_format($product->price,2) }}</div>
    <p class="mt-4 text-gray-700">{{ $product->description }}</p>

    <form class="mt-6 flex items-center gap-3" method="POST" action="{{ route('cart.add') }}">
      @csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      <input type="number" min="1" value="1" name="qty" class="w-24 border rounded-xl p-2">
      <button class="px-4 py-2 rounded-xl bg-black text-white">Añadir al carrito</button>
    </form>
  </div>
</div>
@endsection
