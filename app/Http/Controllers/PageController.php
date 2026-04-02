<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Str;
use Auth;
use Alert;

class PageController extends Controller
{
   
   public function index(){
    if (in_array('master_settings', Session::get('permissions')->toArray())){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Page View";
        $page_data=Page::get();
        return view('admin.page.index',compact('title','page_data'));
        }else{
             return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }
   public function edit(Request $request,$page_id){
     if (in_array('master_settings', Session::get('permissions')->toArray())){
            $id=Auth::user()->id;
            $user=User::where('id',$id)->first();
            $title=$user->name." : About Us Settings";
            $data=Page::where('id',$page_id)->first();
            return view('admin.page.edit',compact('title','data')); 
        }else{
             return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
   }
   public function update(Request $request,$id){


            $data_array=array(
            'title'=>$request->title,
            'description'=>$request->description,

        );
                        
        $update=Page::where('id',$id)->update($data_array);

        if($update){
            return back()->with('pass', 'Page Information updated Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in updation of Page Information'); 
        }
           
    }
}
