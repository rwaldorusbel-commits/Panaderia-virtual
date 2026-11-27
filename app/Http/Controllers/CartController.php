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
        $this->cart->add($product, max(1, (int) $request->input('quantity', 1)));

        return back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($this->cart->owns($item), 403);
        $this->cart->update($item, (int) $request->input('quantity', 1));

        return back();
    }

    public function remove(CartItem $item)
    {
        abort_unless($this->cart->owns($item), 403);
        $this->cart->remove($item);

        return back();
    }
}
