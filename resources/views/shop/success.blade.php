@extends('layouts.app')

@section('content')
<div class="text-center space-y-3">
  <h1 class="text-3xl font-bold">¡Pago exitoso! 🎉</h1>
  <p>Gracias por tu compra. Te enviaremos un correo con los detalles.</p>
  <a class="px-4 py-2 rounded-xl border" href="{{ route('shop.index') }}">Seguir comprando</a>
</div>
@endsection
resources/views/shop/cancel.blade.php
@extends('layouts.app')

@section('content')
<div class="text-center space-y-3">
  <h1 class="text-3xl font-bold">Pago cancelado</h1>
  <p>Tu pedido no fue procesado. Puedes intentarlo de nuevo.</p>
  <a class="px-4 py-2 rounded-xl border" href="{{ route('cart.index') }}">Volver al carrito</a>
</div>
@endsection
