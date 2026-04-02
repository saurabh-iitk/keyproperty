<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Map extends Model
{
   use HasFactory;
    protected $table = "map_setting";
    protected $primaryKey = "id";
    protected $fillable = [
        'map_key',
    ];
}
