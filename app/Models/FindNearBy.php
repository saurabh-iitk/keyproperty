<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FindNearBy extends Model
{
    use HasFactory;
    protected $table = "find_near_by";
    protected $primaryKey = "id";
    protected $fillable = [
        'reference_id',
        'name',
        'email',
        'phone',
        'action_type',
        'rent_type',
        'city',
        'property_type',
        'residential_type',
        'bedroom_type',
        'commercial_type',
        'size',
        'budget',
    ];
}
