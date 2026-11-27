<?php

namespace App\Enums;

enum DeliveryType: string
{
    case Delivery = 'delivery';
    case Recojo = 'recojo';

    public function label(): string
    {
        return match ($this) {
            self::Delivery => 'Delivery',
            self::Recojo => 'Recojo en tienda',
        };
    }
}
