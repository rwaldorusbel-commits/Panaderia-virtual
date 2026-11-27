<?php

namespace App\Filament\Admin\Resources\Ingredients;

use App\Filament\Admin\Resources\Ingredients\Pages\CreateIngredient;
use App\Filament\Admin\Resources\Ingredients\Pages\EditIngredient;
use App\Filament\Admin\Resources\Ingredients\Pages\ListIngredients;
use App\Filament\Admin\Resources\Ingredients\Schemas\IngredientForm;
use App\Filament\Admin\Resources\Ingredients\Tables\IngredientsTable;
use App\Models\Ingredient;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class IngredientResource extends Resource
{
    protected static ?string $model = Ingredient::class;

    protected static ?string $modelLabel = 'Insumo';
    protected static ?string $pluralModelLabel = 'Insumos';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;
    protected static string|UnitEnum|null $navigationGroup = 'Inventario';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return IngredientForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IngredientsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIngredients::route('/'),
            'create' => CreateIngredient::route('/create'),
            'edit' => EditIngredient::route('/{record}/edit'),
        ];
    }
}
