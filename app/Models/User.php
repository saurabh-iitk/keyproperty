<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $hidden = ['password'];

    protected $fillable = [
        'id',
        'name',
        'phone',
        'slug',
        'city',
        'email',
        'password',
        'role_id',
        'is_allowed_posting',
        'is_allowed_user',
        'pkg_id',
        'status',
        'parent_id',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function role()
    {
        return $this->hasOne('App\Models\Role', 'id', 'role_id');
    }


    protected static function boot()
    {
        parent::boot();

        // Handle the creating event to generate a unique slug
        static::creating(function ($user) {
            $user->slug = static::generateUniqueSlug($user->name);
        });
    }

    protected static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
