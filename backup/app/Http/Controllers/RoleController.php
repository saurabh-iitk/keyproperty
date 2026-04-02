<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\User;
use Auth;
use Alert;

class RoleController extends Controller
{
     public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Role View";
        $role_data=Role::get();
        return view('admin.role.index',compact('title','role_data'));
    }
    public function create()
    {
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add Role";
        return view('admin.role.add',compact('title'));
    }
    public function store(Request $request){
     
        $name=$request->name;

            $validator = Validator::make($request->all(), [
                'name' => 'unique:roles',
                ],
             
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
                        $insert=Role::create(
                            [
                            'name'=>$name
                            ]
                        );
                        if($insert){
                         return back()->with('pass', 'Role inserted Successfully...!'); 
                        }else{

                        return back()->with('fail', 'Error in insertion of Role'); 
                        }
                }

        
    }
    public function update(Request $request,$id){

        $name=$request->name;
            

            $validator = Validator::make($request->all(), [
                'name' => 'unique:roles',
                ],
             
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
                    

                        $update=Role::where('id',$id)->update(
                            [
                                'name' => $name,
                            ]
                        );

                    
                
                    if($update){
                        return back()->with('pass', 'Role updated Successfully...!'); 
                    }else{
                        return back()->with('fail', 'Error in updation of Role'); 
                    }
            }
    }
    public function edit(Request $request){
     $id=$request->segment(4);
     $title="Super Admin : Edit role";
     $role_data=Role::where('id',$id)->first();
     return view('admin.role.edit',compact('title','role_data'));
    }
    public function status(Request $request) {
        $id = $request->id;
        $data=Role::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            Role::where('id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            Role::where('id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
}
