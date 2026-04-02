<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    protected $table = "properties";
    protected $primaryKey = "id";
    protected $fillable = [
        'bhk_id',
        'def_price',
        'min_price',
        'title',
        'code',
        'slug',
        'short_content',
        'content',
        'youtube_link',
        'promoter_email',
        'promoter_mobile',
        'promoter_name',
        'brochure_link',
        'floor_plan',
        'video_file',
        'feature_img',
        'gallery',
        'no_bed',
        'no_bathroom',
        'square',
        'no_garage',
        'year_built',
        'area',
        'state_id',
        'city_id',
        'address',
        'map_lat',
        'map_lng',
        'category_id',
        'furnishing',
        'amenties',
        'is_sold',
        'property_type',
        'possession',
        'page_url',
        'project_size',
        'project_developer',
        'high_cost',
        'low_cost',
        'total_unit',
        'project_area',
        'why_choose',
        'rera_reg',
        'price_list',
        'unit_section',
        'specification',
        'connect_road',
        'builder_logo',
        'property_type',
        'user_id',
    ];


 /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city()
    {
        return $this->belongsTo('App\Models\City');
    }
    
    public function mediaFiles()
    {
        return $this->belongsToMany(Media::class, 'properties', 'id', 'id');
    }
}
