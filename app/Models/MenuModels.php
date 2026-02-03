<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'description', 'description_ar',
        'icon', 'display_order', 'is_active', 'is_available'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }
}

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'description', 'description_ar',
        'sku', 'barcode', 'category_id', 'price', 'cost_price',
        'discount_price', 'discount_type', 'discount_until',
        'is_available', 'stock_quantity', 'low_stock_alert',
        'image', 'color', 'preparation_time', 'is_modifier_only'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_modifier_only' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

class Modifier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'price', 'type', 'min_select',
        'max_select', 'category_id', 'menu_item_id'
    ];

    public function options(): HasMany
    {
        return $this->hasMany(ModifierOption::class);
    }
}

class ModifierOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'price', 'is_default', 'modifier_id'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];
}

class Combo extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'description', 'description_ar',
        'items', 'price', 'discount_price', 'is_available'
    ];

    protected $casts = [
        'items' => 'array',
        'is_available' => 'boolean',
    ];
}
