<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;
    protected $table = "media_files";
    protected $primaryKey = "id";
    protected $fillable = [
        'file_name',
        'file_path',
        'user_id',
        'server',
    ];
    
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'properties', 'id', 'id');
    }
    
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'projects', 'id', 'id');
    }
    
}
