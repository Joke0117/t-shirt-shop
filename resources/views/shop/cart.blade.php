@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tu carrito</h1>

@if(empty($items))
  <p>Tu carrito está vacío.</p>
@else
  <div class="space-y-4">
    @foreach($items as $row)
      <div class="bg-white rounded-2xl p-4 shadow flex items-center gap-4">
        <img class="w-24 h-24 object-cover rounded-xl bg-gray-100"
             src="{{ $row['product']->image_path ? asset('storage/'.$row['product']->image_path) : 'https://via.placeholder.com/200?text=Camiseta' }}"
             alt="{{ $row['product']->name }}">
        <div class="flex-1">
          <div class="font-semibold">{{ $row['product']->name }}</div>
          <div class="text-gray-700">${{ number_format($row['product']->price,2) }}</div>
          <form class="mt-2 flex items-center gap-2" method="POST" action="{{ route('cart.update') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $row['product']->id }}">
            <input type="number" min="0" name="qty" value="{{ $row['qty'] }}" class="w-24 border rounded-xl p-1">
            <button class="px-3 py-1 rounded-xl border">Actualizar</button>
          </form>
        </div>
        <div class="text-right">
          <div class="font-semibold">Subtotal: ${{ number_format($row['subtotal'],2) }}</div>
          <form class="mt-2" method="POST" action="{{ route('cart.remove') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $row['product']->id }}">
            <button class="text-red-600 hover:underline">Eliminar</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-6 flex items-center justify-between">
    <form method="POST" action="{{ route('cart.clear') }}">
      @csrf
      <button class="px-4 py-2 rounded-xl border">Vaciar carrito</button>
    </form>
    <div class="text-xl font-bold">Total: ${{ number_format($total,2) }}</div>
  </div>

  <div class="mt-4 text-right">
    @auth
      <a class="px-4 py-2 rounded-xl bg-black text-white" href="{{ route('checkout.index') }}">Ir a pagar</a>
    @else
      <a class="px-4 py-2 rounded-xl bg-black text-white" href="{{ route('login') }}">Inicia sesión para pagar</a>
    @endauth
  </div>
@endif
@endsection
