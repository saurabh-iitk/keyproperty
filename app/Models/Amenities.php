<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Amenities extends Model
{
    use HasFactory;
    protected $table = "amenities";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'icon',
        'user_id',
    ];
}
