<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "lead";
    protected $fillable = [
        'property_id',
        'name',
        'email',
        'mobile',
        'otp',
        'lead_type',
        'is_otp_verified',
    ];
}


