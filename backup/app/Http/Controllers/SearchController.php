<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Category;
use App\Models\State;
use Session;
use DB;
use Helper;
use Auth;
use Alert;

class SearchController extends Controller
{
    public function fetchData(Request $request){

        $city=$request->search_city;
        $city_id=Helper::fetchCity_id($city);
        $city_data=DB::table('districts')->where('district_id', $city_id)->first();
        Session::put('location_data',$city_data);
        $category_id=$request->category_id;
        $category=Helper::fetch_category($category_id);
        if(!empty($category)){
            $category_name=$category->name;
        }else{
            $category_name="All";
        }
        $property_type=$request->property_type;

        $min_amt=$request->min_amt;
        $max_amt=$request->max_amt;

        $category_data=Category::get();
        $name=$city;
        $state_data=State::get();
        if($city_id!="" && $property_type!="" && $category_id!="Property Type" && $min_amt!="" && $max_amt!=""){

            $property_data=Property::
            select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
            ->join('states','states.state_id','=','properties.state_id')
            ->join('districts','districts.district_id','=','properties.city_id')
            ->join('users','users.id','=','properties.user_id')
            ->join('profile_setting','profile_setting.user_id','=','users.id')
            ->where('properties.city_id',$city_id)
            ->where('property_type',$property_type)
            ->where('category_id',$category_id)
            ->whereBetween('properties.def_price', [$min_amt, $max_amt])
            ->orderBy('properties.title', 'Asc')
            ->paginate(15);
        }elseif($city_id!="" && $property_type!="" && $category_id=="Property Type" && $min_amt=="" && $max_amt==""){

            $property_data=Property::
            select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
            ->join('states','states.state_id','=','properties.state_id')
            ->join('districts','districts.district_id','=','properties.city_id')
            ->join('users','users.id','=','properties.user_id')
            ->join('profile_setting','profile_setting.user_id','=','users.id')
            ->where('properties.city_id',$city_id)
            ->where('property_type',$property_type)
            ->orderBy('properties.title', 'Asc')
            ->paginate(15);
        }elseif($city_id!="" && $property_type!="" && $category_id!="Property Type" && $min_amt=="" && $max_amt==""){

            $property_data=Property::
            select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
            ->join('states','states.state_id','=','properties.state_id')
            ->join('districts','districts.district_id','=','properties.city_id')
            ->join('users','users.id','=','properties.user_id')
            ->join('profile_setting','profile_setting.user_id','=','users.id')
            ->where('properties.city_id',$city_id)
            ->where('property_type',$property_type)
            ->where('category_id',$category_id)
            ->orderBy('properties.title', 'Asc')
            ->paginate(15);
        }elseif($city_id!="" && $property_type!="" && $category_id=="Property Type" && $min_amt!="" && $max_amt!=""){

            $property_data=Property::
            select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
            ->join('states','states.state_id','=','properties.state_id')
            ->join('districts','districts.district_id','=','properties.city_id')
            ->join('users','users.id','=','properties.user_id')
            ->join('profile_setting','profile_setting.user_id','=','users.id')
            ->where('properties.city_id',$city_id)
            ->where('property_type',$property_type)
            ->whereBetween('properties.def_price', [$min_amt, $max_amt])
            ->orderBy('properties.title', 'Asc')
            ->paginate(15);
        }else{
            $property_data=Property::
        select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
        ->join('states','states.state_id','=','properties.state_id')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('properties.city_id',$city_id)
        ->where('property_type',$property_type)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);
        
        }
        $totalRecords=$property_data->total();
        $title="Keyproperty.in : Search Property ".$city;
        return view('front.search',compact('title','property_data','property_type','totalRecords','city_data','name','category_name','category_data','state_data'));
        
    }
    public function fetchDatabyCategory(Request $request){

        $city=$request->city;
        $city_id=Helper::fetchCity_id($city);
        $city_data=DB::table('districts')->where('district_id', $city_id)->first();
        Session::put('location_data',$city_data);
        $category_id=$request->id;
        $category=Helper::fetch_category($category_id);
         if(!empty($category)){
            $category_name=$category->name;
        }else{
            $category_name="All";
        }

        $property_type=$request->type;
        $category_data=Category::get();
        $name=$city;
        $state_data=State::get();

        $property_data=Property::
        select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
        ->join('states','states.state_id','=','properties.state_id')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('properties.city_id',$city_id)
        ->where('property_type',$property_type)
        ->where('category_id',$category_id)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);
        $totalRecords=$property_data->total();
        $title="Keyproperty.in : Search Property ".$city;
               return view('front.search',compact('title','property_data','property_type','totalRecords','city_data','name','category_name','category_data','state_data'));
      
        
     
        
    }
}
