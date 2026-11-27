<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class VentasSemana extends ChartWidget
{
    protected ?string $heading = 'Ventas de los últimos 7 días';

    protected function getData(): array
    {
        $dias = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());

        return [
            'datasets' => [[
                'label' => 'Ventas (S/)',
                'data' => $dias->map(fn ($d) => (float) Order::whereDate('created_at', $d)
                    ->where('status', '!=', OrderStatus::Cancelado)
                    ->sum('total'))->all(),
            ]],
            'labels' => $dias->map(fn ($d) => $d->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
