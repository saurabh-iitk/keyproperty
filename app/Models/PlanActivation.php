<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanActivation extends Model
{
    use HasFactory;
    protected $table = "plan_activation";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'user_id',
        'pkg_id',
        'start_date',
        'activation_by',
        'expiry_date',       

    ];
}
