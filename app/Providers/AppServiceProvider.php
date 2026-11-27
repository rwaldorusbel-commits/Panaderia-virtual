<?php

namespace App\Providers;

use Filament\Tables\Table;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Table::configureUsing(fn (Table $table) => $table
            ->striped()
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(25));
    }
}
