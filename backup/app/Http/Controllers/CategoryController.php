<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\User;
use Auth;
use Alert;

class CategoryController extends Controller
{
    public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Category View";
        $attr_data=Category::where('user_id',$id)->get();
        return view('admin.category.index',compact('title','attr_data'));
    }
    public function create()
    {
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add Category";
        return view('admin.category.add',compact('title'));
    }
    public function store(Request $request){
     
        $name=$request->name;
        $id=Auth::user()->id;

        //$path_load=public_path('/uploads/');

        $path_load="/home/triproperties/domains/triagroproperties.com/public_html/keyproperty/uploads/";


            $validator = Validator::make($request->all(), [
                'name' => 'required | unique:category',
                'icon' => 'max:1096',
                ],
                [
                    'name.required' => 'Name can not empty',
                    'name.unique' => 'Category Name is already exists',
                    'max'   => 'Image should be less than 1 MB'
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

                        if ($request->hasFile('icon')) {
                            $image1 = $request->file('icon');
                            $icon = rand(100,999).time().'.'.$image1->getClientOriginalExtension();
                            $destinationPath = $path_load.'icon/';
                            $image1->move($destinationPath, $icon);

                            $data = array(
                                'name' => $name,
                                'user_id' => $id,
                                'icon' => $icon, 
                            );
                        }else{
                            $data = array(
                                'name' => $name,
                                'user_id' => $id,
                            );
                        }
                       
                       
                        $insert=Category::create($data);
                         
                        if($insert){
                         return back()->with('pass', 'Category inserted Successfully...!'); 
                        }else{

                        return back()->with('fail', 'Error in insertion of Category'); 
                        }
                }

        
    }
    public function update(Request $request,$id){

        //$path_load=public_path('/uploads/');
        $user_id=Auth::user()->id;

        $path_load="/home/triproperties/domains/triagroproperties.com/public_html/keyproperty/uploads/";


        $name=$request->name;

            $validator = Validator::make($request->all(), [
                  'name' => 'required',
                ],
                [
                    'name.required' => 'Name can not empty',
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
                   
                    if ($request->hasFile('icon')) {
                            $image1 = $request->file('icon');
                            $icon = rand(100,999).time().'.'.$image1->getClientOriginalExtension();
                            $destinationPath = $path_load.'icon/';
                            $image1->move($destinationPath, $icon);

                            $update=Category::where('id',$id)->update(
                                [
                                    'name' => $name,
                                    'user_id' => $user_id,
                                    'icon' => $icon,
                                ]
                            );
                        }else{
                            $update=Category::where('id',$id)->update(
                                [
                                    'name' => $name,
                                    'user_id' => $user_id,
                                ]
                            );
                        }
                        

                   
                
                    if($update){
                        return back()->with('pass', 'Category updated Successfully...!'); 
                    }else{
                        return back()->with('fail', 'Error in updation of Role'); 
                    }
            }
    }
    public function edit(Request $request){
     $id=$request->segment(4);
     $title="Super Admin : Edit Category";
    $attr_data=Category::where('id',$id)->first();
     return view('admin.category.edit',compact('title','attr_data'));
    }
    public function status(Request $request) {
        $id = $request->id;
        $data=Category::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            Category::where('id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            Category::where('id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
}
