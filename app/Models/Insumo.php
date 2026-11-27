<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Insumo extends Model
{
    // 👇 Agrega esta línea para decirle a Laravel el nombre exacto de la tabla
    protected $table = 'ingredients';

    protected $fillable = ['name', 'unit', 'stock', 'cost_per_unit'];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'recipe_items')->withPivot('quantity');
    }
}
