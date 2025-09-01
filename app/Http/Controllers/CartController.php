<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function getCart()
    {
        return session()->get('cart', []);
    }

    protected function saveCart($cart)
    {
        session(['cart' => $cart]);
    }

    public function index()
    {
        $cart = $this->getCart();
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal = $product->price * $qty;
                $total += $subtotal;
                $items[] = compact('product','qty','subtotal');
            }
        }
        return view('shop.cart', compact('items','total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'nullable|integer|min:1'
        ]);
        $qty = $request->input('qty', 1);
        $cart = $this->getCart();
        $cart[$request->product_id] = ($cart[$request->product_id] ?? 0) + $qty;
        $this->saveCart($cart);
        return redirect()->route('cart.index')->with('success', 'Producto añadido al carrito');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:0'
        ]);
        $cart = $this->getCart();
        if ($request->qty == 0) unset($cart[$request->product_id]);
        else $cart[$request->product_id] = $request->qty;

        $this->saveCart($cart);
        return back()->with('success','Carrito actualizado');
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required|integer']);
        $cart = $this->getCart();
        unset($cart[$request->product_id]);
        $this->saveCart($cart);
        return back()->with('success','Producto eliminado');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success','Carrito vaciado');
    }
}