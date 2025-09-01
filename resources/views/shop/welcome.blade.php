@extends('layouts.app')

@section('content')
<section class="text-center space-y-4">
  <h1 class="text-3xl md:text-5xl font-extrabold">¡Bienvenid@ a mi tienda de camisetas!</h1>
  <p class="text-gray-600">Regístrate o inicia sesión para ver todas las camisetas.</p>
  <div class="flex items-center justify-center gap-3">
    <a href="{{ route('register') }}" class="px-4 py-2 rounded-2xl bg-black text-white">Crear cuenta</a>
    <a href="{{ route('login') }}" class="px-4 py-2 rounded-2xl border">Ingresar</a>
  </div>
</section>

<section class="mt-10">
  <h2 class="text-xl font-semibold mb-4">Destacados</h2>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @forelse($featured as $p)
      <a href="{{ route('shop.show',$p) }}" class="bg-white rounded-2xl p-3 shadow hover:shadow-md transition">
        <img class="w-full aspect-[4/3] object-cover rounded-xl bg-gray-100"
             src="{{ $p->image_path ? asset('storage/'.$p->image_path) : 'https://via.placeholder.com/600x450?text=Camiseta' }}" alt="{{ $p->name }}">
        <div class="mt-3">
          <div class="font-semibold">{{ $p->name }}</div>
          <div class="text-gray-700">${{ number_format($p->price,2) }}</div>
        </div>
      </a>
    @empty
      <p>No hay productos aún.</p>
    @endforelse
  </div>
</section>
@endsection
