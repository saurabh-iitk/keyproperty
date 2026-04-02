<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavouriteProperty extends Model
{
    use HasFactory;
    protected $table = "favourite_property";
    protected $fillable = [
        'property_id',
        'user_id',
    ];
}


