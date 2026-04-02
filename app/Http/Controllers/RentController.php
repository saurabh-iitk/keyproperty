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
use Illuminate\Support\Facades\DB;

class RentController extends Controller
{
    public function rent(Request $request)
    {
        $property_type=$request->segment(1);
        $page_type=$request->segment(1);
        $slug=$request->segment(2);
        $city=City::where('slug',$slug)->first();
        $name=$city->districts;
        $city_id=$city->district_id;

        if(!empty($request->property_type) && isset($request->property_type))
        {
            $property_data = $property_data->where('property_type', $request->property_type);
        }

        $property_data_summary = Property::select(
            'category.name as category_name',
            'category.id as category_id',
            'category.property_type as category_type',
            DB::raw('COUNT(properties.id) as property_count')
        )
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('category', 'category.id', '=', 'properties.category_id')
        ->where('properties.city_id', $city_id)
        ->where('category.status', 1)
        ->where('properties.property_type', $property_type)
        ->groupBy('category.name', 'category.id', 'category.property_type')
        ->get();

        $locality_data_summary = Property::select(
            'properties.address as property_address',
            DB::raw('COUNT(properties.id) as property_count')
        )
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->where('properties.city_id', $city_id)
        ->where('properties.property_type', $property_type)
        ->groupBy('properties.address')
        ->get();

        $category_data=Category::get();
        $state_data=State::get();
        $property_data=Property::select('properties.id','properties.*','districts.district_id','districts.districts','users.id as uid', 'users.slug as user_slug', 'users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('properties.city_id', $city_id)
        ->where('property_type', $property_type)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);
        $totalRecords=$property_data->total();
        Session::put('location_data',$city);

        $data['city_name'] =  $city->districts;
        $data['page_type'] =  $page_type;
        
        $title="Keyproperty.in : Rent in ".$city->districts;
        return view('front.buy',compact('title','property_data','slug','property_type','totalRecords','city','name','category_data','state_data', 'property_data_summary', 'locality_data_summary'), $data);
    }

    public function propertyDetails(Request $request)
    {
        $property_type=$request->segment(1);
        $slug=$request->segment(3);
        $property=Property::select('properties.id','properties.*','districts.district_id','districts.districts','users.id as uid','users.slug as user_slug','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon','profile_setting.contact')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('property_type',$property_type)->where('properties.slug',$slug)->first();
        $property_data_summary = Property::select(
            'category.name as category_name',
            'category.id as category_id',
            'category.property_type as category_type',
            DB::raw('COUNT(properties.id) as property_count')
        )
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('category', 'category.id', '=', 'properties.category_id')
        ->where('properties.city_id', $property->city_id)
        ->where('properties.property_type', $property_type)
        ->where('category.status', 1)
        ->groupBy('category.name', 'category.id', 'category.property_type')
        ->get();
        $locality_data_summary = Property::select(
            'properties.address as property_address',
            DB::raw('COUNT(properties.id) as property_count')
        )
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->where('properties.city_id', $property->city_id)
        ->where('properties.property_type', $property_type)
        ->groupBy('properties.address')
        ->get();
        $title = Helper::getPropertyTitle($property, 'Rent');
        return view('front.propertyDetails',compact('title','property','property_data_summary','locality_data_summary'));
    }
}
