<?php

namespace App\Http\Requests;

use App\Enums\DeliveryType;
use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use App\Services\CartService;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],

            // Validamos que si es delivery, la zona y dirección sean obligatorias
            'delivery_zone_id' => ['required_if:delivery_type,delivery', 'nullable', 'exists:delivery_zones,id'],
            'address' => ['required_if:delivery_type,delivery', 'nullable', 'string', 'max:255'],

            'phone' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Validación personalizada para el monto mínimo
     */
    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            // Si el usuario eligió Delivery (usando el valor en texto 'delivery')
            if ($this->delivery_type === 'delivery') {

                // Obtener el carrito
                $cartService = app(CartService::class);
                $cart = $cartService->cart();

                $montoMinimo = 15.00; // 👈 Define aquí tu monto mínimo

                if ($cart->subtotal() < $montoMinimo) {
                    $validator->errors()->add(
                        'delivery_type',
                        "El monto mínimo para Delivery es de S/ " . number_format($montoMinimo, 2) . ". Tu subtotal actual es S/ " . number_format($cart->subtotal(), 2) . ". Elige 'Recojo en tienda' o agrega más productos."
                    );
                }
            }
        });
    }
}
