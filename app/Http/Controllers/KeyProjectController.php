<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use App\Models\Project;
use App\Models\ProjectSEO;
use Auth;
use Alert;

class KeyProjectController extends Controller
{
    public function projectDetails(Request $request){
        $type=$request->segment(1);
        $slug=$request->segment(3);
        $title="Keyproperty.in : Property Details";
        $projects=Project::select('projects.id','projects.*','states.state_id','states.state','districts.district_id','districts.districts','users.id as uid','users.name','users.email','profile_setting.whatsapp','profile_setting.user_icon','profile_setting.contact')->join('states','states.state_id','=','projects.state_id')->join('districts','districts.district_id','=','projects.city_id')->join('users','users.id','=','projects.user_id')->join('profile_setting','profile_setting.user_id','=','users.id')->where('projects.slug',$slug)->first();
       
       
        return view('front.projectDetails',compact('title','projects','type'));
    }
}
