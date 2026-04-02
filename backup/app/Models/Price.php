<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
     use HasFactory;
    protected $table = "price";
    protected $primaryKey = "id";
    protected $fillable = [
            'bhk_id',
            'property_id',
            'user_id',
            'amount',
            'price_status',
            'status',
          

    ];
}
