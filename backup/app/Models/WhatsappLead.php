<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WhatsappLead extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "cb_whatsapp_lead";
    protected $fillable = [
            'name',
            'whatsapp_no',
            'action_type',
            'property_for',
            'type',
            'property_status',
            'budget',
            'size',
            'city',
            'locality',
            'project_name',
            'sq_ft_plot',
            'sq_ft_construction',
            'demand_price',
    ];
}
