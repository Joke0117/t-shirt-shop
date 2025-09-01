<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\{ProductController, OrderController};
use App\Http\Controllers\CategoriaController;   // CRUD clásico con vistas
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\CategoryController;   // API JSON categorías

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/create-session', [CheckoutController::class, 'createSession'])->name('checkout.createSession');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

Route::post('/categories/{id}/toggle', [CategoryController::class, 'toggleActive']);
Route::post('/camisetas/{id}/toggle', [CamisetaController::class, 'toggleActive']);
Route::patch('/camisetas/{id}/toggle', [CamisetaController::class, 'toggleActive'])
    ->name('camisetas.toggle');
Route::patch('/categories/{id}/toggle', [CategoryController::class, 'toggleActive'])
    ->name('categories.toggle');

// Ruta principal del panel admin
Route::get('/admin', function () {
    return redirect()->route('camisetas.index');
})->name('admin.dashboard');

// ✅ CRUD de categorías SOLO API JSON (sin edit/create)
Route::resource('categories', CategoryController::class);

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // CRUD clásico (Blade)
    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);

    // 🚀 CRUD JSON de camisetas
    Route::apiResource('camisetas', CamisetaController::class);

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/session', [CheckoutController::class, 'createSession'])->name('checkout.session');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

    // Administración solo admin
    Route::prefix('admin')->middleware('is_admin')->group(function () {
        Route::resource('productos', ProductController::class);
        Route::get('pedidos', [OrderController::class, 'index'])->name('orders.index');
        Route::get('pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
    });
});

// Tienda pública
Route::get('/', [ShopController::class, 'welcome'])->name('welcome');
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/producto/{product}', [ShopController::class, 'show'])->name('shop.show');

// Carrito
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/actualizar', [CartController::class, 'update'])->name('cart.update');
Route::post('/carrito/eliminar', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');

require __DIR__.'/auth.php';