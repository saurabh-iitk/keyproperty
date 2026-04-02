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
class ProjectController extends Controller
{
     public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Project View";
        $project_data=Project::select('projects.*','users.id as uid')->join('states','states.state_id','=','projects.state_id')->join('districts','districts.district_id','=','projects.city_id')->join('users','users.id','=','projects.user_id')->get();
        return view('admin.project.index',compact('title','project_data'));
    }
    public function create()
    {
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add Project";
        $state_data=State::get();
        return view('admin.project.add',compact('title','state_data'));
    }
    public function store(Request $request){
        $id=Auth::user()->id;
        $title=$request->title;
        $slug=Str::slug($title, '-');
        
        $data_array=array(
            'title'=>$request->title,
            'slug'=>$slug,
            'content'=>$request->content,
            'banner'=>$request->banner,
            'min_price'=>$request->min_price,
            'max_price'=>$request->max_price,
            'state_id'=>$request->state_id,
            'city_id'=>$request->city_id,
            'map_lat'=>$request->map_lat,
            'map_lng'=>$request->map_lng,
            'address'=>$request->address,
            'project_size'=>$request->project_size,
            'user_id'=>$id,


        );
        $project=Project::create($data_array);
        $project_id=$project->id;
        $dataseo = array(
            'project_id'=>$project_id,
            'seo_index'=>$request->seo_index,
            'seo_tag'=>$request->seo_tag,
            'seo_meta'=>$request->seo_meta,
            'seo_desc'=>$request->seo_desc,
            'seo_image'=>$request->seo_file,
            'facebook_title'=>$request->facebook_title,
            'facebook_desc'=>$request->facebook_desc,
            'twitter_title'=>$request->twitter_title,
            'twitter_desc'=>$request->twitter_desc,

        );

        $insert=ProjectSEO::create($dataseo);
        if($insert){
            return back()->with('pass', 'Project inserted Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in insertion of Project'); 
        }
    }
    public function edit($project_id)
    {
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Edit Project";
        $state_data=State::get();
        $project_data=Project::select('projects.*','project_seo.id as pseo','project_seo.*','states.*','districts.*')->join('states','states.state_id','=','projects.state_id')->join('districts','districts.district_id','=','projects.city_id')->join('project_seo','project_seo.project_id','=','projects.id')->where('projects.id',$project_id)->first();
        return view('admin.project.edit',compact('title','state_data','project_data'));
    }
    public function update(Request $request,$project_id){
        $id=Auth::user()->id;
        $title=$request->title;
        $slug=Str::slug($title, '-');
        
        $data_array=array(
            'title'=>$request->title,
            'slug'=>$slug,
            'content'=>$request->content,
            'banner'=>$request->banner,
            'min_price'=>$request->min_price,
            'max_price'=>$request->max_price,
            'state_id'=>$request->state_id,
            'city_id'=>$request->city_id,
            'map_lat'=>$request->map_lat,
            'map_lng'=>$request->map_lng,
            'address'=>$request->address,
            'is_assured'=>$request->is_assured,
            'project_size'=>$request->project_size,
            'user_id'=>$id,


        );
        $project=Project::where('id',$project_id)->update($data_array);
        $dataseo = array(
            'seo_index'=>$request->seo_index,
            'seo_tag'=>$request->seo_tag,
            'seo_meta'=>$request->seo_meta,
            'seo_desc'=>$request->seo_desc,
            'seo_image'=>$request->seo_file,
            'facebook_title'=>$request->facebook_title,
            'facebook_desc'=>$request->facebook_desc,
            'twitter_title'=>$request->twitter_title,
            'twitter_desc'=>$request->twitter_desc,

        );

        $insert=ProjectSEO::where('project_id',$project_id)->update($dataseo);
        if($insert){
            return back()->with('pass', 'Project Updated Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in updation of Project'); 
        }
    }

}
