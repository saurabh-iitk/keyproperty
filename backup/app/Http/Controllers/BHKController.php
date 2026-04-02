<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\BHK;
use App\Models\User;
use Auth;
use Alert;
class BHKController extends Controller
{
    public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : BHK View";
        $bhk_data=BHK::where('user_id',$id)->get();
        return view('admin.bhk.index',compact('title','bhk_data'));
    }
    public function create()
    {
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add BHK";
        return view('admin.BHK.add',compact('title'));
    }
    public function store(Request $request){
     
        $name=$request->name;
        $id=Auth::user()->id;

            $validator = Validator::make($request->all(), [
                'name' => 'required | unique:BHK',
                ],
                [
                    'name.required' => 'Name can not empty',
                    'name.unique' => 'BHK Name is already exists',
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

                            $data = array(
                                'name' => strtoupper($name),
                                'user_id' => $id,
                            );
                   
                        $insert=BHK::create($data);
                         
                        if($insert){
                         return back()->with('pass', 'BHK inserted Successfully...!'); 
                        }else{

                        return back()->with('fail', 'Error in insertion of BHK'); 
                        }
                }

        
    }
    public function update(Request $request,$id){

        $user_id=Auth::user()->id;
        $name=$request->name;

            $validator = Validator::make($request->all(),[
                'name' => 'required | unique:BHK',
                ],
                [
                    'name.required' => 'Name can not empty',
                    'name.unique' => 'BHK Name is already exists',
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
                   
                    
                            $update=BHK::where('id',$id)->update(
                                [
                                    'name' => $name,
                                    'user_id' => $user_id,
                                ]
                            );
                     
                    if($update){
                        return back()->with('pass', 'BHK updated Successfully...!'); 
                    }else{
                        return back()->with('fail', 'Error in updation of Role'); 
                    }
            }
    }
    public function edit(Request $request){
     $id=$request->segment(4);
     $title="Super Admin : Edit BHK";
    $attr_data=BHK::where('id',$id)->first();
     return view('admin.BHK.edit',compact('title','attr_data'));
    }
    public function status(Request $request) {
        $id = $request->id;
        $data=BHK::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            BHK::where('id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            BHK::where('id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
}
