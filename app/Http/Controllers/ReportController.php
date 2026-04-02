<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lead;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function property_lead_report()
    {
        $user = auth()->user();
        $title = 'Property Lead Report';
        $leads = Lead::join('properties', 'lead.property_id', '=', 'properties.id')
            ->where('properties.user_id', $user->id)
            ->select('lead.*', 'properties.slug', 'properties.title') // Include the slug column from the properties table
            ->get();
        
        $data['title'] = 'Property Lead Report';
        return view('admin.report.lead', compact('leads', 'data', 'title'));
    }
}
