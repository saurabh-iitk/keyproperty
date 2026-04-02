<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Str;

class Property extends Model
{
    use HasFactory, SoftDeletes;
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
        'total_floor',
        'which_floor',
        'total_parking',
        'year_built',
        'facing',
        'area_unit',
        'area',
        'state_id',
        'city_id',
        'locality',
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
        'is_featured'
    ];


    protected static function boot()
    {
        parent::boot();
        static::creating(function ($property) {
            $property->slug = static::generateUniqueSlug($property->title);
        });
    }
    
    protected static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        if ($count) {
            $randomNumber = mt_rand(1, 9999);
            $uniqueRandomNumber = $randomNumber . '_' . time();
            $count = $uniqueRandomNumber;
        }

        return $count ? "{$slug}-{$count}" : $slug;
    }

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
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
