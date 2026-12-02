<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        return view('cart.index', ['cart' => $this->cart->cart()]);
    }

    public function add(Request $request, Product $product)
    {
        // Bloquea productos agotados
        if ($product->stock <= 0) {
            return back()->with('error', 'Este producto está agotado.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));

        // Bloquea pedir más de lo que hay en stock
        if ($quantity > $product->stock) {
            return back()->with('error', "Solo quedan {$product->stock} unidades.");
        }

        $this->cart->add($product, $quantity);

        return back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($this->cart->owns($item), 403);

        $quantity = (int) $request->input('quantity', 1);

        // Evita subir la cantidad por encima del stock
        if ($quantity > $item->product->stock) {
            return back()->with('error', "Solo quedan {$item->product->stock} unidades.");
        }

        $this->cart->update($item, $quantity);

        return back();
    }

    public function remove(CartItem $item)
    {
        abort_unless($this->cart->owns($item), 403);
        $this->cart->remove($item);

        return back();
    }
}
