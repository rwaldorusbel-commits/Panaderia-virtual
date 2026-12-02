<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    // 👇 Agregamos 'allergens' al final de la lista
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'image', 'stock', 'is_active', 'allergens'
,'discount_price'];

    protected $casts = ['price' => 'decimal:2', 'is_active' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function insumos(): BelongsToMany
    {
        return $this->belongsToMany(Insumo::class, 'recipe_items')
            ->withPivot('quantity');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /**
     * Un producto está agotado cuando su stock llega a 0.
     */
    public function getAgotadoAttribute(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Costo de producir UNA unidad del producto según su receta.
     */
    public function unitCost(): float
    {
        return (float) $this->insumos->sum(
            fn ($insumo) => (float) $insumo->pivot->quantity * (float) $insumo->cost_per_unit
        );
    }
}
