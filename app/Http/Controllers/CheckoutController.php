<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use RuntimeException;
use Illuminate\Support\Facades\Auth; // Importación de Auth

class CheckoutController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->cart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('catalog.index');
        }

        return view('checkout.index', [
            'cart' => $cart,
            'zones' => DeliveryZone::where('is_active', true)->get(),
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orders)
    {
        try {
            $order = $orders->createFromCart($request->user(), $request->validated());
        } catch (RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()])->withInput();
        }

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        // 👇 Aquí adentro va el abort_unless
        abort_unless($order->user_id === Auth::id(), 403);

        return view('checkout.success', compact('order'));
    }
}
