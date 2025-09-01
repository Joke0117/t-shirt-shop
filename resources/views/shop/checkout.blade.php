@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    {{-- ✅ Mensajes de éxito o cancelación --}}
    @if(session('checkout_status') === 'success')
        <div class="bg-green-100 text-green-800 px-6 py-4 rounded-xl shadow mb-8 flex items-center justify-between">
            <span class="font-semibold">✅ ¡Gracias por tu compra! Tu pedido ha sido procesado correctamente.</span>
            <a href="{{ route('shop.index') }}" class="underline font-medium">Seguir comprando</a>
        </div>
    @elseif(session('checkout_status') === 'cancel')
        <div class="bg-red-100 text-red-800 px-6 py-4 rounded-xl shadow mb-8 flex items-center justify-between">
            <span class="font-semibold">❌ El pago fue cancelado. Puedes intentar nuevamente.</span>
            <a href="{{ route('checkout.index') }}" class="underline font-medium">Reintentar</a>
        </div>
    @endif

    {{-- ✅ Checkout --}}
    <h1 class="text-3xl font-bold mb-8">🛒 Finalizar compra</h1>

    <div class="grid md:grid-cols-3 gap-8">
        <!-- Lista de productos -->
        <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Tu carrito</h2>
            <div class="divide-y">
                @foreach($items as $item)
                    <div class="flex items-center gap-4 py-4">
                        <img src="{{ $item['product']->image_path ? asset('storage/'.$item['product']->image_path) : 'https://via.placeholder.com/100' }}"
                             class="w-20 h-20 object-cover rounded-lg border">
                        <div class="flex-1">
                            <h3 class="font-semibold text-lg">{{ $item['product']->name }}</h3>
                            <p class="text-gray-600">Cantidad: {{ $item['qty'] }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-gray-800 font-medium">${{ number_format($item['subtotal'], 2) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Resumen -->
        <div class="bg-gray-50 rounded-2xl shadow p-6 h-fit">
            <h2 class="text-xl font-semibold mb-4">Resumen de pedido</h2>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium">${{ number_format($total,2) }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Envío</span>
                <span class="font-medium text-green-600">Gratis</span>
            </div>
            <hr class="my-3">
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span>${{ number_format($total,2) }}</span>
            </div>

            <!-- Botón Stripe -->
            <form action="{{ route('checkout.createSession') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit"
                        class="w-full bg-black text-white py-3 rounded-xl text-lg font-semibold hover:bg-gray-800 transition">
                    Pagar con tarjeta 💳
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
