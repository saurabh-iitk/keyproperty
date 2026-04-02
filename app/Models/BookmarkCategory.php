<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookmarkCategory extends Model
{
    use HasFactory;
    protected $table = "bookmark_category";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'status',
    ];
    
    public function bookmarks()
    {
        return $this->hasMany(BookmarkLink::class, 'bookmark_category_id');
    }
}
