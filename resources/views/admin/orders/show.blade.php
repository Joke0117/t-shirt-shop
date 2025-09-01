@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Pedido #{{ $order->id }}</h1>

<div class="bg-white rounded-2xl p-4 shadow">
  <div class="mb-2">Cliente: <strong>{{ $order->user?->name }}</strong></div>
  <div class="mb-2">Estado: <strong>{{ ucfirst($order->status) }}</strong></div>
  <div class="mb-4">Total: <strong>${{ number_format($order->total,2) }}</strong></div>

  <table class="w-full">
    <thead>
      <tr class="text-left">
        <th class="py-2">Producto</th>
        <th class="py-2">Cantidad</th>
        <th class="py-2">Precio</th>
        <th class="py-2">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $it)
        <tr class="border-t">
          <td class="py-2">{{ $it->product?->name }}</td>
          <td class="py-2">{{ $it->quantity }}</td>
          <td class="py-2">${{ number_format($it->unit_price,2) }}</td>
          <td class="py-2">${{ number_format($it->subtotal,2) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<a class="mt-4 inline-block px-4 py-2 rounded-xl border" href="{{ route('orders.index') }}">Volver</a>
@endsection
