<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function cart(): Cart
    {
        $cart = Auth::check()
            ? Cart::firstOrCreate(['user_id' => Auth::id()])
            : Cart::firstOrCreate(['session_id' => session()->getId()]);

        return $cart->load('items.product');
    }

    public function add(Product $product, int $qty = 1): void
    {
        $item = $this->cart()->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = ($item->quantity ?? 0) + $qty;
        $item->save();
    }

    public function update(CartItem $item, int $qty): void
    {
        $qty > 0 ? $item->update(['quantity' => $qty]) : $item->delete();
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function owns(CartItem $item): bool
    {
        return $item->cart_id === $this->cart()->id;
    }

    public function clear(): void
    {
        $this->cart()->items()->delete();
    }
}
