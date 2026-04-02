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
    public function fetchData(Request $request)
    {
        $city_name = '';
        $city_data = null;
        $data['locality_data'] = []; // Initialize locality_data as an empty array

        if(!empty($request->search_city) && isset($request->search_city))
        {
    
            $city_name = '';
            $city_data = null;
            // if(!empty($request->search_city) && isset($request->search_city))
            {
                $city_name=$request->search_city;
                $city_id=Helper::fetch_city_by_name($city_name);
                $city_data=DB::table('districts')->where('district_id', $city_id)->first();
                Session::put('location_data',$city_data);
                $data['locality_data']= Property::where('city_id', $city_data->district_id)->whereNotNull('locality')->groupBy('locality')->pluck('locality');
            }

            if(!empty($request->main_category_id) && isset($request->main_category_id))
            {
                $property_type=$request->main_category_id;
                $category_ids = Category::where('property_type', $property_type)->pluck('id');
            }
            else
            {
                $category_ids = Category::pluck('id');
            }

            if(!empty($request->category_id) && isset($request->category_id))
            {
                $category_id=$request->category_id;
                $category=Helper::fetch_category($category_id);
                $category_name=$category->name;
            }
            else
            {
                $category_id= null;
                $category_name = 'All';
            }
            
            $property_type=$request->property_type;
            $title=$request->title;

            $property_data_summary = Property::select(
                'category.name as category_name',
                'category.id as category_id',
                'category.property_type as category_type',
                DB::raw('COUNT(properties.id) as property_count')
            )
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->join('category', 'category.id', '=', 'properties.category_id')
            ->where('category.status', 1)
            ->groupBy('category.name', 'category.id', 'category.property_type');

            $locality_data_summary = Property::select(
                'properties.address as property_address',
                DB::raw('COUNT(properties.id) as property_count')
            )
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->groupBy('properties.address');
            

            $property_data=Property::
            select('properties.id','properties.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name', 'users.slug as user_slug',  'users.role_id',  'users.email','profile_setting.whatsapp','profile_setting.user_icon')
            ->join('states','states.state_id','=','properties.state_id')
            ->join('districts','districts.district_id','=','properties.city_id')
            ->join('users','users.id','=','properties.user_id')
            ->join('profile_setting','profile_setting.user_id','=','users.id');

            $data['min_amt']='';
            $data['max_amt']='';
            $data['title']='';
            $data['search_address']='';
            
            $data['category_id']='';
            $data['main_category_id']='';
            $data['search_title']= '';
            $data['search_category_id']= '';

            if(!empty($request->address))
            {
                $data['search_address']=$request->address;
            }

            if(!empty($request->category_id))
            {
                $data['search_category_id']=$request->category_id;
            }

            if(!empty($request->title))
            {
                $data['search_title']=$request->title;
            }

            if(!empty($request->min_amt))
            {
                $data['min_amt']=$request->min_amt;
            }

            if(!empty($request->max_amt))
            {
                $data['max_amt']=$request->max_amt;
            }
            

            if(isset($city_id))
            {
                $property_data = $property_data->where('properties.city_id', $city_id);
                $property_data_summary = $property_data_summary->where('properties.city_id', $city_id);
                $locality_data_summary = $locality_data_summary->where('properties.city_id', $city_id);
            }

            if(isset($title))
            {
                $property_data = $property_data->where('properties.title', 'LIKE', "%$title%");
                $property_data_summary = $property_data_summary->where('properties.title', 'LIKE', "%$title%");
                $locality_data_summary = $locality_data_summary->where('properties.title', 'LIKE', "%$title%");
            }

            if(isset($category_id) && $category_id!='All' )
            {
                $property_data = $property_data->where('properties.category_id',  $category_id);
                $property_data_summary = $property_data_summary->where('properties.category_id',  $category_id);
                $locality_data_summary = $locality_data_summary->where('properties.category_id',  $category_id);
                $data['category_id'] = $category_id;
            }
            
            
            $property_data_summary = $property_data_summary->whereIn('properties.category_id', $category_ids);
            $locality_data_summary = $locality_data_summary->whereIn('properties.category_id', $category_ids);
            $property_data = $property_data->whereIn('properties.category_id', $category_ids);
            
            if(!empty($request->property_type) && isset($request->property_type))
            {
                $property_data = $property_data->where('properties.property_type', $request->property_type);
                $property_data_summary = $property_data_summary->where('properties.property_type', $request->property_type);
                $locality_data_summary = $locality_data_summary->where('properties.property_type', $request->property_type);
                $data['property_type'] = $request->property_type;
            }
            
            if(isset($request->min_amt))
            {
                $min_amt = $request->min_amt;
                $property_data = $property_data->where('properties.def_price', '>', $min_amt);
                $property_data_summary = $property_data_summary->where('properties.def_price', '>', $min_amt);
                $locality_data_summary = $locality_data_summary->where('properties.def_price', '>', $min_amt);
                $data['min_amt'] = $min_amt;
            }

            if(isset($request->max_amt))
            {
                $max_amt = $request->max_amt;
                $property_data = $property_data->where('properties.def_price', '<', $max_amt);
                $property_data_summary = $property_data_summary->where('properties.def_price', '<', $max_amt);
                $locality_data_summary = $locality_data_summary->where('properties.def_price', '<', $max_amt);
                $data['max_amt'] = $max_amt;

            }
            $sort = $request->query('sort', '');

            if(isset($sort))
            {

                switch ($sort) {
                    case 'latest':
                        $property_data = $property_data->latest();
                        break;
                    case 'oldest':
                        $property_data =  $property_data->oldest();
                        break;
                    case 'price_high':
                        $property_data = $property_data->orderBy('def_price', 'asc');
                        break;
                    case 'price_low':
                        $property_data = $property_data->orderBy('def_price', 'desc');
                        break;
                    case 'name_high':
                        $property_data = $property_data->orderBy('title', 'asc');
                        break;
                    case 'name_low':
                        $property_data =  $property_data->orderBy('title', 'desc');
                        break;
                    default:
                        $property_data =  $property_data->latest();
                        break;
                }
            }
            else
            {
                $property_data = $property_data->latest();
            }

            $property_data = $property_data->paginate(15);
            $totalRecords=$property_data->total();

            $property_data_summary = $property_data_summary->get();
            $locality_data_summary = $locality_data_summary->get();

            $data['total_record'] = $totalRecords;
            $data['city_name'] = $city_name;
            $data['main_category_id'] = $request->main_category_id;
            $data['totalRecords'] =  '';
            $data['slug'] =  $totalRecords;
            $title="Keyproperty.in : Search Property ".$city_name;
            return view('front.search',compact('title','property_data','property_type','city_data','category_name','property_data_summary', 'locality_data_summary'), $data);
        }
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
