<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ==========================================
// REDIRECCIÓN DE LA RAÍZ
// ==========================================
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('catalog.index')
        : redirect()->route('login');
})->name('home');

// ==========================================
// RUTAS DE ADMINISTRADOR (Protegidas)
// ==========================================
Route::middleware('auth')->prefix('gestion')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // --- Rutas de Productos ---
    Route::get('/productos', [AdminController::class, 'productos'])->name('productos');
    Route::get('/productos/crear', [AdminController::class, 'crearProducto'])->name('productos.create');
    Route::post('/productos', [AdminController::class, 'guardarProducto'])->name('productos.store');
    Route::get('/productos/{product}/editar', [AdminController::class, 'editarProducto'])->name('productos.edit');
    Route::put('/productos/{product}', [AdminController::class, 'actualizarProducto'])->name('productos.update');
    Route::delete('/productos/{product}', [AdminController::class, 'eliminarProducto'])->name('productos.destroy');
     Route::patch('/productos/{product}/stock', [AdminController::class, 'updateStock'])->name('productos.stock');

    // --- Rutas de Insumos 👇 (Estas eran las que faltaban) ---
    Route::get('/insumos', [AdminController::class, 'insumos'])->name('insumos');
    Route::get('/insumos/crear', [AdminController::class, 'crearInsumo'])->name('insumos.create');
    Route::post('/insumos', [AdminController::class, 'guardarInsumo'])->name('insumos.store');
    Route::get('/insumos/{insumo}/editar', [AdminController::class, 'editarInsumo'])->name('insumos.edit');
    Route::put('/insumos/{insumo}', [AdminController::class, 'actualizarInsumo'])->name('insumos.update');
    Route::delete('/insumos/{insumo}', [AdminController::class, 'eliminarInsumo'])->name('insumos.destroy');


    // --- Rutas de Pedidos ---
    Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('pedidos');
});

// Alias opcional: /dashboard redirige a /admin
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

// ==========================================
// RUTAS DE LA TIENDA (Clientes)
// ==========================================
Route::middleware('auth')->group(function () {

    Route::get('/tienda', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/categoria/{category:slug}', [CatalogController::class, 'category'])->name('catalog.category');
    Route::get('/producto/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

    Route::prefix('carrito')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/agregar/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/actualizar/{item}', [CartController::class, 'update'])->name('update');
        Route::delete('/quitar/{item}', [CartController::class, 'remove'])->name('remove');
    });

    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/mis-pedidos/{order:code}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/exito/{order:code}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// ==========================================
// RUTAS PÚBLICAS
// ==========================================
Route::post('/webhooks/pago', [PaymentWebhookController::class, 'handle'])->name('webhooks.payment');


require __DIR__.'/auth.php';
