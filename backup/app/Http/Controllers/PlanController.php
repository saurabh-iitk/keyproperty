<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Package;
use App\Models\User;
use App\Models\Role;
use App\Models\PlanActivation;
use Illuminate\Support\Str;
use Auth;
use Alert;


class PlanController extends Controller
{
    public function edit(Request $request){
        $pid=$request->segment(4);
        $id=Auth::user()->id;
        $title=" Plan Activation";
        return view('admin.plan.add',compact('title','pid')); 
        
    }
    public function store(Request $request){

        if (in_array('package_store', Session::get('permissions')->toArray())){
     
        $id=Auth::user()->id; 
        $pkg_id=$request->pkg_id ;
        $pkg_data=Package::where('id',$pkg_id)->first();
        $is_allowed_posting=$pkg_data->posting_count;
        $is_allowed_user=$pkg_data->user_count;
        $user_id=$request->user_search_id ;  

        $data_array=array(
                'is_allowed_posting'=>$is_allowed_posting,
                'is_allowed_user'=>$is_allowed_user,
                'pkg_id'=>$pkg_id,

        );
        $updateUser=User::where('id',$user_id)->update($data_array);
        $current_date=date("Y-m-d H:i:s");
        $expiry_date = date('Y-m-d H:i:s', strtotime($current_date. ' +30 days'));
    
        $data_array2=array(
                'user_id'=>$user_id,
                'pkg_id'=>$pkg_id,
                'activation_by'=>$id,
                'expiry_date'=>$expiry_date,

        );
        $data=PlanActivation::where('user_id',$user_id)->first();
        if($data){
            $plan=PlanActivation::where('user_id',$user_id)->update($data_array2);
        }else{

            $plan=PlanActivation::create($data_array2);
        }
        if($plan){
            return back()->with('pass', 'Plan Avtivate Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in Activation'); 
        }
    }else{
             return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }  
    }
}


