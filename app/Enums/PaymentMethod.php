<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Tarjeta = 'tarjeta';
    case Yape = 'yape';
    case Plin = 'plin';
    case ContraEntrega = 'contra_entrega';

    public function label(): string
    {
        return match ($this) {
            self::Tarjeta => 'Tarjeta',
            self::Yape => 'Yape',
            self::Plin => 'Plin',
            self::ContraEntrega => 'Contra entrega',
        };
    }
}
