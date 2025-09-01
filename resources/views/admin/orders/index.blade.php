@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Pedidos</h1>
<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="w-full min-w-[700px]">
    <thead>
      <tr class="text-left">
        <th class="py-2 px-3">ID</th>
        <th class="py-2 px-3">Cliente</th>
        <th class="py-2 px-3">Total</th>
        <th class="py-2 px-3">Estado</th>
        <th class="py-2 px-3">Fecha</th>
        <th class="py-2 px-3"></th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $o)
        <tr class="border-t">
          <td class="py-2 px-3">#{{ $o->id }}</td>
          <td class="py-2 px-3">{{ $o->user?->name }}</td>
          <td class="py-2 px-3">${{ number_format($o->total,2) }}</td>
          <td class="py-2 px-3">{{ ucfirst($o->status) }}</td>
          <td class="py-2 px-3">{{ $o->created_at->format('Y-m-d H:i') }}</td>
          <td class="py-2 px-3">
            <a class="underline" href="{{ route('orders.show',$o) }}">Ver</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
