<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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

class RentController extends Controller
{
    public function rent(Request $request){
     
        $property_type=$request->segment(1);
        $slug=$request->segment(2);
        $city=City::where('slug',$slug)->first();
        $name=$city->districts;
        $city_id=$city->district_id;
        $category_data=Category::get();
        $state_data=State::get();
        // $property_data=Property::select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')->join('states','states.state_id','=','properties.state_id')->join('districts','districts.district_id','=','properties.city_id')->join('users','users.id','=','properties.user_id')->join('profile_setting','profile_setting.user_id','=','users.id')->where('properties.city_id',$city_id)->where('property_type',$property_type)->get();
        $property_data = Property::select('properties.id', 'properties.*', 'states.state_id', 'states.state', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon')
        ->join('states', 'states.state_id', '=', 'properties.state_id')
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('users', 'users.id', '=', 'properties.user_id')
        ->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
        ->where('properties.city_id', $city_id)
        ->where('property_type', $property_type)
        ->paginate(10);
        /*dd($property_data);
        exit;*/
        // $count=count($property_data);
        // $totalRecords=count($property_data);
        $count = $property_data->count();
        $totalRecords = $property_data->total();
        $title="Keyproperty.in : Rent in ".$city->districts;
        return view('front.buy',compact('title','property_data','slug','property_type','count','totalRecords','city','name','category_data','state_data'));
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
