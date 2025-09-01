<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Product, Order, OrderItem};
use Stripe\StripeClient;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')
                ->with('warning', 'Tu carrito está vacío');
        }

        $items = [];
        $total = 0;
        foreach ($cart as $productId => $qty) {
            $product = Product::findOrFail($productId);
            $subtotal = $product->price * $qty;
            $total += $subtotal;
            $items[] = compact('product','qty','subtotal');
        }

        return view('shop.checkout', compact('items','total'));
    }

    public function createSession(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $lineItems = [];
        $orderTotal = 0;
        foreach ($cart as $productId => $qty) {
            $product = Product::findOrFail($productId);
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $product->name],
                    'unit_amount' => (int) round($product->price * 100),
                ],
                'quantity' => $qty,
            ];
            $orderTotal += $product->price * $qty;
        }

        /** @var \Stripe\Checkout\Session $session */
        $session = $stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',
            'line_items' => $lineItems,
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $orderTotal,
            'status' => 'pending',
            'stripe_session_id' => $session->id,
        ]);

        foreach ($cart as $productId => $qty) {
            $p = Product::findOrFail($productId);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $p->id,
                'quantity' => $qty,
                'unit_price' => $p->price,
                'subtotal' => $p->price * $qty,
            ]);
        }

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');
        if ($sessionId) {
            $order = Order::where('stripe_session_id', $sessionId)->first();
            if ($order) {
                $order->update(['status' => 'paid']);
            }
            session()->forget('cart');
        }

        // ✅ Redirige al mismo checkout con mensaje flash
        return redirect()->route('checkout.index')->with('checkout_status', 'success');
    }

    public function cancel()
    {
        // ✅ Redirige al mismo checkout con mensaje flash
        return redirect()->route('checkout.index')->with('checkout_status', 'cancel');
    }
}