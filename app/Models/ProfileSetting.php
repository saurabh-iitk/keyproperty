<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    use HasFactory;
    protected $table = "profile_setting";
    protected $primaryKey = "id";
    protected $fillable = [
            'site_tile',
            'user_id',
            'user_info',
            'slogan',
            'site_desc',
            'icon',
            'facebook',
            'twitter',
            'instagram',
            'logo',
            'logo_tranparent',
            'icon',
            'contact_banner',
            'gallery',
            'test_name1',
            'test_desc1',
            'testPhoto1',
            'test_name2',
            'test_desc2',
            'testPhoto2',
            'test_name3',
            'test_desc3',
            'testPhoto3',
            'fact_title1',
            'fact_photo1',
            'fact_title2',
            'fact_photo2',
            'fact_title3',
            'fact_photo3',
            'whatsapp',
            'email',
            'contact',
            'contact_name',
            'map_key',
            'updated_at',
            'deleted_at',
            'created_at',
            'remote_image',
    ];
}
