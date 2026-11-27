<?php

namespace App\Services;

class DeliveryCalculator
{
    /**
     * Regla sobre el TOTAL del carrito, no por producto.
     * Recojo en tienda: siempre permitido, sin mínimo.
     */
    public function calculate(float $subtotal, string $method): array
    {
        // 👇 Acepta 'pickup' o 'recojo'. Si es cualquiera de los dos, se permite siempre.
        if ($method === 'pickup' || $method === 'recojo') {
            return ['allowed' => true, 'fee' => 0.0, 'message' => null];
        }

        $min  = config('delivery.min_order');
        $free = config('delivery.free_from');

        if ($subtotal < $min) {
            return [
                'allowed' => false,
                'fee'     => 0.0,
                'message' => sprintf('Te faltan S/ %.2f para pedir con delivery. También puedes recoger en tienda.', $min - $subtotal),
            ];
        }

        if ($subtotal >= $free) {
            return ['allowed' => true, 'fee' => 0.0, 'message' => 'Envío gratis'];
        }

        return [
            'allowed' => true,
            'fee'     => (float) config('delivery.fee'),
            'message' => sprintf('Agrega S/ %.2f más y el envío es gratis.', $free - $subtotal),
        ];
    }
}
