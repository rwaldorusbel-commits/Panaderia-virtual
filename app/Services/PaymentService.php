<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;

class PaymentService
{
    public function initiate(Order $order): Payment
    {
        // Aquí se integra la pasarela real (Culqi, Niubiz, Mercado Pago, etc.)
        return Payment::create([
            'order_id' => $order->id,
            'method' => $order->payment_method,
            'status' => 'pendiente',
            'reference' => 'REF-' . $order->code,
            'amount' => $order->total,
        ]);
    }

    public function markPaid(string $reference, array $payload = []): void
    {
        Payment::where('reference', $reference)->update([
            'status' => 'pagado',
            'payload' => json_encode($payload),
        ]);
    }
}
