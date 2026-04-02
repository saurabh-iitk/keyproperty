<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class City extends Model
{
    use HasFactory,  SoftDeletes;
    protected $table = "districts";
    protected $primaryKey = "district_id";
    protected $fillable = [
        'districts',
        'icon',
        'state_id',
        'slug',
    ];
}
