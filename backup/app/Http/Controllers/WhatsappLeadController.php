<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WhatsappLead;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhatsappLeadController extends Controller
{
    public function whatsapp_lead()
    {
        $id = Auth::user()->id;
        $user = User::where('id', $id)->first();
        $title = $user->name . " : WhatsappLead View";
        $whatsappLeads = WhatsappLead::all();
        return view('admin.report.whatsapp-lead.index', compact('title', 'whatsappLeads'));
    }

    public function status(Request $request)
    {
        $id = $request->id;
        $data = WhatsappLead::where('id', $id)->first();
        $status = $data->status;
        if ($status == 1) {
            WhatsappLead::where('id', $id)->update(['status' => 0]);
            return $status = 0;
        } else {
            WhatsappLead::where('id', $id)->update(['status' => 1]);
            return $status = 1;
        }
    }

    public function all_whatsapp_lead()
    {
        $id = Auth::user()->id;
        $user = User::where('id', $id)->first();
        $title = $user->name . " : All WhatsappLead View";
        $allwhatsappLeads = DB::table('cb_all_whatsapp_lead')->get();
        return view('admin.report.all-whatsapp-lead.index', compact('title', 'allwhatsappLeads'));
    }

    public function all_whatsapp_lead_status(Request $request)
    {
        $id = $request->id;
        $data = DB::table('cb_all_whatsapp_lead')->where('id', $id)->first();
        $status = $data->status;
        if ($status == 1) {
            DB::table('cb_all_whatsapp_lead')->where('id', $id)->update(['status' => 0]);
            return $status = 0;
        } else {
            DB::table('cb_all_whatsapp_lead')->where('id', $id)->update(['status' => 1]);
            return $status = 1;
        }
    }
    
    public function insertData()
    {
        $whatsappLeads = WhatsappLead::get();

        foreach ($whatsappLeads as $whatsappLead) {
            DB::table('cb_all_whatsapp_lead')->insert([
                'id' => $whatsappLead->id,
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

        return response('WhatsApp leads inserted into all_whatsapp_lead table successfully.');
    }
}
