<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\City;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\State;
use Auth;
use Alert;

class CityController extends Controller
{
    public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : City View";
        $city_data=City::join('states','states.state_id','=','districts.state_id')->get();
        return view('admin.city.index',compact('title','city_data'));
    }


    public function create()
    {
        $id=Auth::user()->id;
        $state_data=State::get();
        $user=User::where('id',$id)->first();
        $title=$user->name." : User Role";
        return view('admin.city.add',compact('state_data','title'));
    }


    public function store(Request $request){
     
        $state_id=$request->state_id;
        $districts=$request->districts;

        $website_url = url('/');
        $base_path = base_path();
        $public_path = $base_path.'/public';
        $upload_path= $public_path . '/uploads';
        $icon_path= $upload_path . '/icon';



            $validator = Validator::make($request->all(), [
                'state_id' => 'required',
                'districts' => 'required',
                'icon' => 'required|mimes:jpg,png,jpeg|max:2048',
                ],
                [
                    'icon.required' => 'Icon file can not empty',
                    'icon.max' => 'Icon size is too large user maximum 2 mb file',
                    'icon.mimes' => 'Icon must be of the following file type: jpeg, png or jpg.'
                ]
            );
        
       
                if ($validator->fails()) {
                    $html = "<ul style='list-style: none;'>";
                      $message = $validator->messages()->get('*');
                      foreach($message as $error) {
                          $html .= "<li>$error[0]</li>";
                        }
                        $html .= "</ul>";
                    
                    Alert::html('Error during the data validate!', $html, 'error');
                    return redirect()->back();
                    
                }else{

                    $data=City::where('districts',$districts)->count();
           
                        if($data > 0){

                            return back()->with('fail', 'City already exists'); 
                        }

                        if ($request->hasFile('icon'))
                        {
    
                            $file = $request->file('icon');
                            $icon = rand(100,999).time().$state_id.'.'.$file->getClientOriginalExtension();
                            $file->move($icon_path, $icon);
                            
                            $s3_path = '/uploads/icon/';
                            $url = $website_url.'/'.$s3_path.$icon;
    
                            $url = html_entity_decode($url);
                            $contents=   Storage::disk('s3')->put($s3_path.$icon, file_get_contents($url));
                            @unlink($url); // removing local image from server
    
                            $data = array(
                                'state_id' => $state_id,
                                'districts' => $districts,
                                'icon' => $icon, 
                            );
                        }
                        else
                        {
                            $data = array(
                                'state_id' => $state_id,
                                'districts' => $districts,
                            );
                        }

                        $insert=City::create($data);
                         

                        if($insert){
                         return back()->with('pass', 'City inserted Successfully...!'); 
                        }else{

                        return back()->with('fail', 'Error in insertion of City'); 
                        }
                }

        
    }


    public function update(Request $request,$id){

        $website_url = url('/');
        $base_path = base_path();
        $public_path = $base_path.'/public';
        $upload_path= $public_path . '/uploads';
        $icon_path= $upload_path . '/icon';

        $state_id=$request->state_id;
        $districts=$request->districts;

            $validator = Validator::make($request->all(), [
                'icon' => 'nullable|mimes:jpg,png,jpeg|max:2048',
            ],
            [
                
                'icon.max' => 'Icon size is too large maximum 2 mb file',
                'icon.mimes' => 'Icon must be of the following file type: jpeg, png or jpg.'
            ]
            );
            if ($validator->fails()) {
                            $html = "<ul style='list-style: none;'>";
                            $message = $validator->messages()->get('*');
                            foreach($message as $error) {
                                $html .= "<li>$error[0]</li>";
                            }
                            $html .= "</ul>";
                        
                        Alert::html('Error during the data validate!', $html, 'error');
                        return redirect()->back();
                        
                }else
                {
                   
                    if ($request->hasFile('icon')) 
                    {

                        $file = $request->file('icon');
                        $icon = rand(100,999).time().$state_id.'.'.$file->getClientOriginalExtension();
                        $file->move($icon_path, $icon);
                        
                        $s3_path = '/uploads/icon/';
                        $url = $website_url.'/'.$s3_path.$icon;

                        $url = html_entity_decode($url);
                        $contents=   Storage::disk('s3')->put($s3_path.$icon, file_get_contents($url));
                        @unlink($url); // removing local image from server

                        $update=City::where('district_id',$id)->update(
                            [
                                'state_id' => $state_id,
                                'districts' => $districts,
                                'icon' => $icon,
                            ]
                        );
                    }
                    else
                    {

                        $update=City::where('district_id',$id)->update(
                            [
                                'state_id' => $state_id,
                                'districts' => $districts,
                            ]
                        );
                    }
                   
                    if($update){
                        return back()->with('pass', 'City updated Successfully...!'); 
                    }else{
                        return back()->with('fail', 'Error in updation of Role'); 
                    }
            }
    }

    public function edit(Request $request){
     $id=$request->segment(4);
     $title="Super Admin : Edit City";
     $city_data=City::join('states','states.state_id','=','districts.state_id')->get();
     $city=City::join('states','states.state_id','=','districts.state_id')->where('district_id',$id)->first();
     $state_data=State::get();
     return view('admin.city.edit',compact('title','city','city_data','state_data'));
    }
    public function status(Request $request) {
        $id = $request->id;
        $data=City::where('district_id',$id)->first();
        $status=$data->status;
        if($status==1){
            City::where('district_id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            City::where('district_id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
   public function allowed(Request $request) {
        $id = $request->id;
        $data=City::where('district_id',$id)->first();
        $is_allowed=$data->is_allowed;
        if($is_allowed=="NOT_ALLOWED"){
            City::where('district_id',$id)->update(['is_allowed'=>"ALLOWED"]);
            return $status=1;
        }else{
            City::where('district_id',$id)->update(['is_allowed'=>"NOT_ALLOWED"]);
            return $status=0;
        }
     
   }
}
