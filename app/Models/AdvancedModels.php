<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'email', 'address', 'points',
        'total_spent', 'visits_count', 'birthday', 'preferences'
    ];

    protected $casts = [
        'total_spent' => 'decimal:2',
        'points' => 'integer',
        'visits_count' => 'integer',
    ];

    public function loyaltyTransactions(): HasMany
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

class LoyaltyTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'type', 'points', 'order_id', 'notes'
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}

class StockItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'sku', 'unit', 'current_stock',
        'minimum_stock', 'cost_per_unit', 'supplier', 'is_low_stock',
        'last_reorder_at'
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'minimum_stock' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
        'is_low_stock' => 'boolean',
    ];

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_item_id', 'type', 'quantity', 'cost_per_unit',
        'reason', 'reference'
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
    ];

    public function stockItem(): BelongsTo
    {
        return $this->belongsTo(StockItem::class);
    }
}

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'type', 'value', 'min_order_amount',
        'apply_to', 'apply_to_ids', 'start_date', 'end_date',
        'max_usage', 'used_count', 'is_active', 'code'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_usage' => 'integer',
        'used_count' => 'integer',
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
