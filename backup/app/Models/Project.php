<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $table = "projects";
    protected $primaryKey = "id";
    protected $fillable = [
            'title',
            'slug',
            'state_id',
            'city_id',
            'address',
            'project_size',
            'banner',
            'map_lat',
            'map_lng',
            'min_price',
            'max_price',
            'user_id',
            'content',

    ];
    
    public function media()
    {
        return $this->hasMany('App\Models\Media');
    }
    
    public function mediaFiles()
    {
        return $this->belongsToMany(Media::class, 'projects', 'id', 'id');
    }
}
