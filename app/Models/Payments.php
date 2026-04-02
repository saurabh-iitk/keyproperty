<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;
    protected $table = "payments";
    protected $primaryKey = "id";
    protected $fillable = [
            'r_payment_id',
            'order_id',
            'user_id',
            'pkg_id',
            'receipt',
            'email',
            'payment_date',
            'amount',
            'contact',
            'method',
            'refund_status',
            'bank',
            'fee',
            'tax',
            'status',
            'json_response',

          

    ];
}
