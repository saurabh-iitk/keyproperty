<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SquareYard extends Model
{
    use HasFactory;
    protected $table = "squareyard";
    protected $primaryKey = "id";
}
