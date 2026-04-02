<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Log extends Model
{
    protected $table = 'cb_log';
    protected $fillable = ['response', 'location'];
}
