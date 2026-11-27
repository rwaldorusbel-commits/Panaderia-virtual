<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\StockMovement;

class InventoryService
{
    public function move(Ingredient $ingredient, string $type, float $qty, ?string $reason = null): void
    {
        $ingredient->movements()->create(compact('type', 'reason') + ['quantity' => $qty]);
        $ingredient->increment('stock', $type === 'entrada' ? $qty : -$qty);
    }
}
