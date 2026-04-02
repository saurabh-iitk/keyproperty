<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class PromoCode extends Model
{
    use HasFactory;
    protected $table = "promo_codes";
    protected $primaryKey = "id";
    protected $fillable = [
        'code',
        'type',
        'amount', // Change 'value' to 'amount'
        'max_discount',
        'max_uses',
        'used_count',
        'valid_from',
        'valid_until',
    ];

    protected $dates = [
        'valid_from',
        'valid_until',
    ];

    protected $casts = [
        'max_discount' => 'decimal:2',
        'amount' => 'decimal:2', // Change 'value' to 'amount'
    ];
}
