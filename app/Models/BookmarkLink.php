<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookmarkLink extends Model
{
    use HasFactory;
    protected $table = "bookmark_link";
    protected $primaryKey = "id";
    protected $fillable = [
        'name',
        'link',
        'city_id',
        'state_id',
        'bookmark_category_id',
    ];
    public function category()
    {
        return $this->belongsTo(BookmarkCategory::class, 'bookmark_category_id');
    }
}
