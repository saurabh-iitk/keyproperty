<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;
    protected $table = "packages";
    protected $primaryKey = "id";
    protected $fillable = [
            'name',
            'is_default',
            'is_paid',
            'pkg_image',
            'amount',
            'slug',
            'short_description',
            'long_description',
            'package_type',
            'posting_count',
            'user_count',
            'meta_keyword',
            'meta_description',
            'payment',
            'package_status',
            'status',
            'profile_page_allowed'
          

    ];
}
