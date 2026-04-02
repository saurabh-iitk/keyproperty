<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSEO extends Model
{
    use HasFactory;
    protected $table = "project_seo";
    protected $primaryKey = "id";
    protected $fillable = [
        'project_id',
        'seo_index',
        'seo_tag',
        'seo_meta',
        'seo_desc',
        'seo_image',
        'facebook_title',
        'facebook_desc',
        'twitter_title',
        'twitter_desc',
        'user_id',

    ];
}
