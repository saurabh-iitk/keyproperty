<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;
    protected $table = "districts";
    protected $primaryKey = "district_id";
    protected $fillable = [
        'districts',
        'icon',
        'state_id',
        'slug',
    ];
}
