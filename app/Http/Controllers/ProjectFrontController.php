<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Property;
use App\Models\PropertySEO;
use App\Models\Project;
use App\Models\Price;
use App\Models\State;
use App\Models\City;
use App\Models\ProfileSetting;
use App\Models\Category;
use Session;
use Helper;
use Alert;

class ProjectFrontController extends Controller
{

   
    public function project(Request $request)
    {
        $slug = $request->segment(2);
        $page_type=$request->segment(1);
        $city = City::where('slug', $slug)->first();
        // $profile_setting = ProfileSetting::where('user_id', Auth::id())->first();
        $name = $city->districts;
        $city_id = $city->district_id;
        $state_data = State::get();
        $project_data = Project::select('projects.*', 'states.state_id', 'states.state', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email')
        ->join('states', 'states.state_id', '=', 'projects.state_id')
        ->join('districts', 'districts.district_id', '=', 'projects.city_id')
        ->join('users', 'users.id', '=', 'projects.user_id')
        ->where('projects.city_id', $city_id);

        $sort = $request->query('sort', '');
        if (isset($sort)) {
            switch ($sort) {
                case 'latest':
                    $project_data = $project_data->orderBy('created_at', 'desc'); 
                    break;
                case 'oldest':
                    $project_data = $project_data->orderBy('created_at', 'asc');
                    break;
                
                default:
                    $project_data = $project_data->latest();
                    break;
            }
        } else {
            $project_data = $project_data->latest();
        }

        
        $project_data = $project_data->get();
        $count = count($project_data);
        $data['page_type'] =  $page_type;

        $title = "Keyproperty.in : Rent in " . $city->districts;
        return view('front.project', compact('title', 'project_data', 'slug', 'count', 'city', 'name', 'state_data'), $data);
    }

    public function propertyDetails(Request $request){
        
       $property_type=$request->segment(1);
       $slug=$request->segment(3);
        $title="Keyproperty.in : Property Details";
        $property=Property::select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon','profile_setting.contact')->join('states','states.state_id','=','properties.state_id')->join('districts','districts.district_id','=','properties.city_id')->join('users','users.id','=','properties.user_id')->join('profile_setting','profile_setting.user_id','=','users.id')->where('property_type',$property_type)->where('properties.slug',$slug)->first();
        $category_data=Category::get();
        $state_data=State::get();
       
        return view('front.propertyDetails',compact('title','property','category_data','state_data'));
    }
}
