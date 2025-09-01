@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row gap-6">
  <aside class="md:w-60">
    <form>
      <label class="block text-sm font-semibold mb-2">Categoría</label>
      <select name="categoria" class="w-full border rounded-xl p-2" onchange="this.form.submit()">
        <option value="">Todas</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(request('categoria')==$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </form>
  </aside>

  <section class="flex-1">
    <h1 class="text-2xl font-bold mb-4">Camisetas</h1>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      @foreach($products as $product)
        <div class="bg-white rounded-2xl p-3 shadow">
          <a href="{{ route('shop.show',$product) }}">
            <img class="h-45 mx-auto object-contain rounded-xl bg-gray-100"
                 src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://via.placeholder.com/600x450?text=Camiseta' }}"
                 alt="{{ $product->name }}">
          </a>
          <div class="mt-3 space-y-1">
            <a href="{{ route('shop.show',$product) }}" class="font-semibold hover:underline">
              {{ $product->name }}
            </a>
            <div class="text-gray-700">
              ${{ number_format($product->price,2) }}
            </div>
          </div>
          <form class="mt-3" method="POST" action="{{ route('cart.add') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="w-full px-3 py-2 rounded-xl bg-black text-white">
              Añadir al carrito
            </button>
          </form>
        </div>
      @endforeach
    </div>

    <div class="mt-6">
      {{ $products->withQueryString()->links() }}
    </div>
  </section>
</div>
@endsection