<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'name_ar', 'logo', 'address', 'phone', 'email',
        'currency', 'currency_symbol', 'tax_rate', 'service_charge_rate',
        'language', 'theme_color', 'is_open', 'receipt_header', 'receipt_footer'
    ];

    protected $casts = [
        'is_open' => 'boolean',
    ];
}
