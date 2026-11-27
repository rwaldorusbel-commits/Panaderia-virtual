<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\OrderStatus;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PanaderiaStats extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $hoy = Order::whereDate('created_at', today())
            ->where('status', '!=', OrderStatus::Cancelado);

        return [
            Stat::make('Pedidos hoy', (clone $hoy)->count())
                ->icon('heroicon-o-shopping-bag'),
            Stat::make('Ventas hoy', 'S/ ' . number_format((clone $hoy)->sum('total'), 2))
                ->color('success'),
            Stat::make('Ventas del mes', 'S/ ' . number_format(
                Order::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->where('status', '!=', OrderStatus::Cancelado)
                    ->sum('total'), 2))
                ->color('success'),
            Stat::make('Pedidos pendientes', Order::where('status', OrderStatus::Pendiente)->count())
                ->color('warning'),
            Stat::make('Productos con poco stock', Product::where('stock', '<=', 5)->count())
                ->color('danger'),
            Stat::make('Insumos bajo mínimo', Ingredient::whereColumn('stock', '<=', 'min_stock')->count())
                ->color('danger'),
        ];
    }
}
