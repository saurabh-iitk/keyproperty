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
use App\Models\Role;
use App\Models\User;
use Session;
use Helper;
use Illuminate\Support\Facades\Crypt;
use Alert;
use App\Models\Package;

class BuyController extends Controller
{
    public function sale(Request $request){
     
        $property_type=$request->segment(1);
        $slug=$request->segment(2);
        $city=City::where('slug',$slug)->first();
        $name=$city->districts;
        $city_id=$city->district_id;
        $category_data=Category::get();
        $state_data=State::get();
        $property_data=Property::select('properties.id','properties.*','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('properties.city_id',$city_id)
        ->where('property_type',$property_type)
        ->orderBy('properties.title', 'Asc')
        ->paginate(15);
        $totalRecords=$property_data->total();
        Session::put('location_data',$city);
        // dd($property_data);
        // exit;
        
        $title="Keyproperty.in : Sale in ".$city->districts;
        return view('front.buy',compact('title','property_data','slug','property_type','totalRecords','city','name','category_data','state_data'));
    
    }
    public function propertyDetails(Request $request){
        
       $property_type=$request->segment(1);
       $slug=$request->segment(3);
        $title="Keyproperty.in : Property Details";
        $property=Property::select('properties.id','properties.*','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon','profile_setting.contact')
        ->join('districts','districts.district_id','=','properties.city_id')
        ->join('users','users.id','=','properties.user_id')
        ->join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('property_type',$property_type)->where('properties.slug',$slug)->first();
        $category_data=Category::get();
        $state_data=State::get();
       
        return view('front.propertyDetails',compact('title','property','category_data','state_data'));
    }
    public function builder(){
        $activeProfile=Package::select('id')->where('profile_page_allowed','!=',Null)->get();
        $userID=[];
        foreach($activeProfile as $activeID){
            $pkg_id=$activeID->id;
            $count=User::select('id')->where('pkg_id',$pkg_id)->count();
            if($count==1){
                $user=User::select('id')->where('pkg_id',$pkg_id)->first(); 
                array_push($userID,$user->id);
            }else{
                $user=User::select('id')->where('pkg_id',$pkg_id)->get();
                foreach($user as $uid){
                    array_push($userID,$uid->id);

                }
            } 
        }
        $userData=User::join('profile_setting','profile_setting.user_id','=','users.id')
        ->whereIn('users.id',$userID)
        ->paginate(10);
        $totalRecord=count($userID);
        $title="Keyproperty.in : Builder List";  
        $data=Session::get('location_data');
        if(empty($data)){
            $city=City::where('slug','mumbai-city')->first();
            Session::put('location_data',$city);
        } 
        return view('front.builderList',compact('title','totalRecord','userData'));
    }
    public function builderProperty(Request $request){
     
        $slug=$request->segment(3);
        if(!empty($slug)){
            $city=City::where('slug',$slug)->first();
            $name=$city->districts;
            $city_id=$city->district_id;
            Session::put('location_data',$city);
        }else{
            $city=City::where('slug','mumbai-city')->first();
            Session::put('location_data',$city);
        }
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
    public function builderProfile(Request $request){
        $slug=$request->segment(3);
        $userD=User::where('slug',$slug)->first();
        $cnt=Package::where('id',$userD->pkg_id)->where('profile_page_allowed','!=',NULL)->count();
        if($cnt != 1){
            return redirect()->route('builder')->with('fail', 'Oops! Builder Page not Authorized');
        }
        $user_type=$request->segment(1);
        $title="Keyproperty.in : Builder Profile";
        $user=User::join('profile_setting','profile_setting.user_id','=','users.id')
        ->where('users.slug',$slug)
        ->first();
        $property_data=Property::where('properties.user_id',$userD->id)
        ->orderBy('properties.title', 'Asc')
        ->get();
        $city=City::where('slug','mumbai-city')->first();
        Session::put('location_data',$city);
        
        return view('front.builderProfile',compact('title','user','user_type','property_data'));

    }
}
