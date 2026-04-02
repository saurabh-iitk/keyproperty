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
use App\Models\BHK;
use App\Models\ProfileSetting;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use App\Models\Lead;
use Session;
use Helper;
use Illuminate\Support\Facades\Crypt;
use Alert;
use App\Models\Package;
use Illuminate\Support\Facades\DB;


class BuyController extends Controller
{
    public function sale(Request $request){
    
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
        ->where('property_type', $property_type);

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
                    $property_data = $property_data->orderBy('def_price', 'desc');
                    break;
                case 'price_low':
                    $property_data = $property_data->orderBy('def_price', 'asc');
                    break;
                case 'name_high':
                    $property_data = $property_data->orderBy('title', 'asc');
                    break;
                case 'name_low':
                    $property_data->orderBy('title', 'desc');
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
        Session::put('location_data',$city);

        $data['city_name'] =  $city->districts;
        $data['page_type'] =  $page_type;
        
        $title="Keyproperty.in : Sale in ".$city->districts;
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
        $title = Helper::getPropertyTitle($property, 'Buy');
        return view('front.propertyDetails',compact('title','property','property_data_summary','locality_data_summary'));
    }
    
    public function saveLead(Request $request)
    {
        $property_id=$request->property_id;
        $name=$request->name;
        $mobile=$request->mobile;
        $email=$request->email;
        $otp=rand(1111, 9999);
        $lead_data= array(
            'property_id' => $property_id,
            'name' => $name,
            'email' => $email,
            'mobile' => $mobile,
            'otp' => $otp,
            'lead_type' => 'ASK_PRICE'
        );

        $lead = Lead::create($lead_data);
        $response = array();
        if($lead)
        {
            Helper::send_sms($mobile, $otp, 'ask_price');
            Session::put('saveLeadOTP', Helper::simple_crypt($otp));
            $response['lead_id']= $lead->id;
            $response['action']= 'OTP_SENT';
            return $response;
        }
    }

    public function resendOtp(Request $request)
    {
        $lead_id=$request->lead_id;
        $mobile=$request->mobile;
        $otp=rand(1111, 9999);
        $lead_update = Lead::where('id', $lead_id)->update(['otp'=> $otp]);
        $response = array();
        Session::put('saveLeadOTP', Helper::simple_crypt($otp));
        Helper::send_sms($mobile, $otp, 'ask_price');
        $response['lead_id']= $lead_id;
        $response['action']= 'OTP_RESENT';
        return $response;
    }

    public function verifyOtp(Request $request)
    {
        $lead_id=$request->lead_id;
        $otp=$request->otp;
        $property_id=$request->property_id;
        $session_otp=Session::get('saveLeadOTP');
        if(Helper::simple_crypt($otp) == $session_otp)
        {
            $lead_update = Lead::where('id', $lead_id)->where('property_id', $property_id)->where('is_otp_verified', 0)->update(['is_otp_verified'=> 1]);
            $response = array();
            $response['action'] = 'OTP_MATCHED';
            $response['message'] = 'Thanks, We have recoreded your interest for the property. Our Team will contact you ASAP.';
            return $response;
        }
        else
        {
            $response = array();
            $response['action'] = 'NOT_MATCHED';
            $response['message'] = 'Invalid OTP, Please enter correct OTP.';
            return $response;
        }
    }

    public function builder(Request $request)
    {
        $data = array();
        $data['search_city'] = '';
        $data['address'] = '';
        $userData = User::join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
                    ->where('users.role_id', 3);
                    
        if ($request->has('search_city')) {
            $data['search_city'] = ucwords($request->search_city);

            $district_id = Helper::fetchCity_id($request->search_city);
            $userData->whereHas('properties', function ($q) use ($district_id) {
                $q->where('city_id', $district_id);
            });
        }

        if ($request->has('address')) {
            $address = $request->address;
            $data['address'] = $address;
            $userData->whereHas('properties', function ($q) use ($address) {
                $q->where('address', 'like', '%' . $address . '%');
            });
        }

        $userData = $userData->paginate(10);
        $totalRecord = $userData->total();
        $title = "Keyproperty.in : Builder List";
        return view('front.builderList', compact('title', 'totalRecord', 'userData'), $data);
    }

    public function broker(Request $request)
    {
        $data = array();
        $data['search_city'] = '';
        $data['address'] = '';
        $userData = User::join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
                    ->where('users.role_id', 6);
                    
        if ($request->has('search_city')) {
            $data['search_city'] = ucwords($request->search_city);

            $district_id = Helper::fetchCity_id($request->search_city);
            $userData->whereHas('properties', function ($q) use ($district_id) {
                $q->where('city_id', $district_id);
            });
        }

        if ($request->has('address')) {
            $address = $request->address;
            $data['address'] = $address;
            $userData->whereHas('properties', function ($q) use ($address) {
                $q->where('address', 'like', '%' . $address . '%');
            });
        }

        $userData = $userData->paginate(10);
        $totalRecord = $userData->total();
        $title = "Keyproperty.in : Broker List";
        return view('front.brokerList', compact('title', 'totalRecord', 'userData'), $data);
    }



    public function builderProperty(Request $request)
    {
        $slug=$request->segment(3);
        $city= Session::get('location_data');
        $roles=Role::where('name', 'like', '%Builder%')->first();
        $role_id=$roles->id;
        $users=User::where('role_id',$role_id)->get();
        $builder_type=$request->segment(1);
        $category_data=Category::get();
        $state_data=State::get();
        $title="Keyproperty.in : Builder Page";       
        $property_data=Role::join('users','users.role_id','=','roles.id')
        ->join('properties','properties.user_id','=','users.id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('roles.id',$role_id)
        ->paginate(15);
       $totalRecords=$property_data->total();

       //  dd($property_data);
        // exit;
        
        return view('front.builder',compact('title','property_data','slug','builder_type','totalRecords','city','name','category_data','state_data'));
    
    }
    public function public_profile(Request $request){
        $slug=$request->segment(2);
        $user=User::where('slug', $slug);

        if($user->count() != 1)
        {
            return redirect()->route('home')->with('fail', 'Profile doesn\'t Exist');
        }

        $user_data=$user->first();
        $title="Keyproperty.in : Profile";
        $user=User::join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('users.slug', $slug)
        ->first();
        $property_data=Property::where('properties.user_id', $user_data->id)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);
        $totalRecords=$property_data->total();
        $data['total_record'] = $totalRecords;
        if($user_data->role_id == 3 || $user_data->role_id == 4 )
        {
            return view('front.builderProfile',compact('title','user','property_data'), $data);
        }
        elseif($user_data->role_id == 5 || $user_data->role_id == 6 )
        {
            return view('front.brokerProfile',compact('title','user','property_data'), $data);
        }
        else
        {
            return view('front.brokerProfile',compact('title','user','property_data'), $data);
        }
    }
     
    // fixed by rashmil on 3rd Feb  
    public function brokerProfile(Request $request){
        $slug=$request->segment(3);
        $user_count=User::where('slug', $slug)
        ->where('role_id', '!=',  3)
        ->where('role_id',  '!=',  4)
        ->count();
        if($user_count != 1)
        {
            return redirect()->route('home')->with('fail', 'Invalid URL');
        }

        $userD=User::where('slug',$slug)->first();
        $user_type=$request->segment(1);
        $title="Keyproperty.in : Broker Profile";

        $user=User::join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('users.slug', $slug)
        ->first();
        $property_data=Property::where('properties.user_id', $userD->id)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);

        $totalRecords=$property_data->total();
        $data['total_record'] = $totalRecords;        
        
        return view('front.brokerProfile',compact('title','user','user_type','property_data'), $data);

    }

}
