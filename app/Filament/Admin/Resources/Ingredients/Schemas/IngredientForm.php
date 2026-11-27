<?php

namespace App\Filament\Admin\Resources\Ingredients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IngredientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('unit')
                    ->required()
                    ->default('kg'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('min_stock')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
