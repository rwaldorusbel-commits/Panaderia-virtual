<?php

namespace App\Services;

use App\Models\User;
use App\Models\Insumo;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderService
{
    public function __construct(
        private CartService $cart,
        private PaymentService $payments,
        private DeliveryCalculator $delivery,
    ) {}

    public function createFromCart(User $user, array $data): Order
    {
        $cart = $this->cart->cart();

        if ($cart->items->isEmpty()) {
            throw new RuntimeException('El carrito está vacío.');
        }

        return DB::transaction(function () use ($user, $data, $cart) {
            // 1. Productos activos con sus insumos (receta)
            $products = Product::with('insumos')
                ->where('is_active', true) // Asegúrate de que en tu BD sea is_active
                ->whereIn('id', $cart->items->pluck('product_id'))
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $needed = [];

            foreach ($cart->items as $item) {
                $product = $products[$item->product_id]
                    ?? throw ValidationException::withMessages([
                        'items' => 'Uno de los productos ya no está disponible.',
                    ]);

                $subtotal += $product->price * $item->quantity;

                foreach ($product->insumos as $insumo) {
                    $needed[$insumo->id] = ($needed[$insumo->id] ?? 0)
                        + $insumo->pivot->quantity * $item->quantity;
                }
            }

            // 2. Regla de delivery
            $rule = $this->delivery->calculate($subtotal, $data['delivery_type']);

            if (! $rule['allowed']) {
                throw ValidationException::withMessages([
                    'delivery_type' => $rule['message'],
                ]);
            }

            // 3. Verifica stock
            $insumos = Insumo::whereIn('id', array_keys($needed))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($needed as $id => $qty) {
                if (! isset($insumos[$id]) || $insumos[$id]->stock < $qty) {
                    $name = $insumos[$id]->name ?? 'un insumo';
                    throw ValidationException::withMessages([
                        'items' => "Sin stock suficiente de {$name} para completar el pedido.",
                    ]);
                }
            }

            // 4. Crea el pedido
            $order = Order::create([
                'code'             => 'PV-' . strtoupper(Str::random(8)),
                'user_id'          => $user->id,
                'delivery_zone_id' => $data['delivery_zone_id'] ?? null,
                'delivery_type'    => $data['delivery_type'],
                'payment_method'   => $data['payment_method'],
                'subtotal'         => $subtotal,
                'delivery_fee'     => $rule['fee'],
                'total'            => $subtotal + $rule['fee'],
                'address'          => $data['address'] ?? null,
                'phone'            => $data['phone'],
                'notes'            => $data['notes'] ?? null,
            ]);

            // 5. Items (CORREGIDO)
            foreach ($cart->items as $item) {
                $product = $products[$item->product_id];

                $order->items()->create([
                    'product_id' => $product->id,
                    'name'       => $product->name,
                    'quantity'   => $item->quantity,
                    'price'      => $product->price,       // 👈 Agregado para solucionar el error
                    'unit_price' => $product->price,
                    'unit_cost'  => $product->unitCost(),  // 👈 Corregido (usando el método de tu modelo)
                ]);
            }

            // 6. Descuenta stock
            foreach ($needed as $id => $qty) {
                $insumos[$id]->decrement('stock', $qty);
            }

            // 7. Pago y limpiar carrito
            $this->payments->initiate($order);
            $this->cart->clear();

            return $order;
        });
    }
}
