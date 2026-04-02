<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BHK extends Model
{
    use HasFactory;
    protected $table = "bhk";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'user_id',
    ];
}
