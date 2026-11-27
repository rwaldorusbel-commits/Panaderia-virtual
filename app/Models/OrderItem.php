<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'price',       // ✅ tu tabla usa 'price', no 'unit_price'
        'quantity',
        'unit_cost',   // ✅ lo agregó costos_recetas_pedidos
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'unit_cost' => 'decimal:4',
        'quantity' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Ganancia de esta línea: (precio - costo) × cantidad
     */
    public function profit(): float
    {
        return ((float) $this->price - (float) $this->unit_cost) * (int) $this->quantity;
    }
}
