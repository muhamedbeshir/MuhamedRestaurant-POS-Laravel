<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'table_id', 'user_id', 'type',
        'status', 'priority', 'customer_name', 'customer_phone',
        'customer_address', 'subtotal', 'tax_amount', 'service_charge',
        'discount', 'total', 'paid_amount', 'remaining',
        'payment_status', 'payment_method', 'payment_reference',
        'notes', 'kitchen_notes'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining' => 'decimal:2',
    ];

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'menu_item_id', 'menu_item_name',
        'quantity', 'unit_price', 'modifiers', 'status', 'notes'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'type', 'method', 'amount',
        'reference', 'cash_tendered', 'change_amount'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'cash_tendered' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 'name', 'name_ar', 'section', 'capacity',
        'qr_code', 'status', 'current_order_id'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function currentOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'current_order_id');
    }
}
