<?php

namespace App\Console\Commands;

use App\Models\WhatsappLead;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class InsertDataIntoAnotherTable extends Command
{
    protected $signature = 'insert:whatsapp-leads';

    protected $description = 'Insert WhatsApp leads into cb_all_whatsapp_lead table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $whatsappLeads = WhatsappLead::get();

        foreach ($whatsappLeads as $whatsappLead) {
            DB::table('cb_all_whatsapp_lead')->insert([
                'name' => $whatsappLead->name,
                'whatsapp_no' => $whatsappLead->whatsapp_no,
                'action_type' => $whatsappLead->action_type,
                'property_for' => $whatsappLead->property_for,
                'type' => $whatsappLead->type,
                'property_status' => $whatsappLead->property_status,
                'budget' => $whatsappLead->budget,
                'size' => $whatsappLead->size,
                'city' => $whatsappLead->city,
                'locality' => $whatsappLead->locality,
                'project_name' => $whatsappLead->project_name,
                'sq_ft_plot' => $whatsappLead->sq_ft_plot,
                'sq_ft_construction' => $whatsappLead->sq_ft_construction,
                'demand_price' => $whatsappLead->demand_price,
                'created_at' => $whatsappLead->created_at,
            ]);

            // Soft delete the corresponding row in whatsappLeads
            WhatsappLead::where('id', $whatsappLead->id)->delete();
        }

        $this->info('WhatsApp leads inserted into all_whatsapp_lead table successfully.');
    }
}
