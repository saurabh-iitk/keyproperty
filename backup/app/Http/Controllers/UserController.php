<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Map;
use App\Models\Media;
use App\Models\Property;
use App\Models\ProfileSetting;
use App\Models\Role;
use App\Models\RoleModulePermission;
use App\Models\State;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Helper;
use Alert;


class UserController extends Controller
{
    public function index(Request $request){
     $id=Auth::user()->id;
     $data=User::select('users.*','roles.name as rname','roles.id as rid')->join('roles','roles.id','=','users.role_id')->where('users.id',$id)->first();
     $role_name=$data->rname;
     $title=$role_name.": User List";
     if($id==1){
            $user_data=User::select('users.*','roles.name as rname','roles.id as rid','packages.id as pid','packages.name as pname')->join('roles','roles.id','=','users.role_id')->join('packages','packages.id','=','users.pkg_id')->get();
            return view('admin.user.list',compact('title','user_data'));
     }else{
     $user_data=User::select('users.*','roles.name as rname','roles.id as rid')->join('roles','roles.id','=','users.role_id')->where('parent_id',$id)->get();
     return view('admin.user.list',compact('title','user_data'));
     }
     


    }
    public function dashboard(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $data['property_count'] = Property::count();
        $data['image_downloaded'] = Property::whereNotNull('gallery')->count();
        $data['image_pending'] = $data['property_count']- $data['image_downloaded'];


        $property_summary = Property::select('city_id', DB::raw('count(city_id) as property_count'))->groupBy('city_id')->orderByDesc('property_count')->get();
        $title=$user->name." : Dashboard";
        return view('admin.dashboard',compact('title','user', 'property_summary'), $data);
    }
    public function logout(){
        Auth::logout();
        Session::flash('fail', 'Logout Successfully...!!');
        return redirect()->route('login');
    }
    public function general_setting(Request $request){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.id',$id)->first();
        $title=$user->name." : User Details";
        return view('admin.user.detail',compact('title','profile'));
    }
    
    public function create()
    {
        $countPost=Helper::getAllowUser();
        if($countPost==0){
             return redirect()->route('user.index')->with('fail', 'You reached maximum user creating level,Please upgrade your Plan'); 
        }
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $role_data=Role::where('id','!=','1')->get();
        $title=$user->name." : Add User";
        return view('admin.user.add',compact('title','role_data'));
    }
    public function store(Request $request){
        $id=Auth::user()->id;
        $titleP=$request->name;
        $rand=rand(100,100);
        $slug=Str::slug($titleP.$rand, '-');
        $request_data=$request->all();
         $validator = Validator::make($request->all(), [
                'name' => 'required|min:3',
                'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
                'password_confirmation' => 'min:6',
                'email' => 'required|email|unique:users',
                'role_id' => 'required',
                ],
                [

                'name.min'=>'Name should be minimum 3 characters',
                'email.unique'=>'Email is already exits in our records',
                'password.min'=>'Password should be minimum 6 characters',
                'password.required_with'=>'Re Password should be Match with password',
     
                ]
            );
             if ($validator->fails()) {
                $html = "<ul style='list-style: none;'>";
                  $message = $validator->messages()->get('*');
                  foreach($message as $error) {
                      $html .= "<li>$error[0]</li>";
                    }
                    $html .= "</ul>";
                
                Alert::html('Fail during the creation!', $html, 'error');
                return redirect()->back();
                
            }else{
                $password=Hash::make($request->password);
                $user= array(

                    'name'=>$request->name,
                    'email'=>$request->email,
                    'password'=>$password,
                    'parent_id'=>$id,
                    'role_id'=>$request->role_id,
                    'slug'=>$slug,

                );
                $insert= User::create($user);;
                if($insert){
                    return back()->with('pass', 'Registration is now done Successfully...!'); 
                }else{

                    return back()->with('fail', 'User is already exists or not Valid Data'); 
                }
            }

        
    }
    public function editProfile(Request $request){
        
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.user_id',$id)->first();
        $title=$user->name." : User Profile";
        return view('admin.user.profile',compact('title','profile'));
    }
    public function update(Request $request,$id){
        $string=$request->gallery;
        $gal=explode(",",$string);

        $page=$request->page;
        
        $user_id=Auth::user()->id;

        if($user_id==1){
            $site_title=$request->site_title;
            $site_desc=$request->site_desc;  
        }else{
            $site_title=null;
            $site_desc=null;
        }
                if($page=="profile"){
                    $name="Profile";
                    $titleP=$request->slug;
                    $slug=Str::slug($titleP, '-');
                    $update=ProfileSetting::where('id',$id)->update(
                        [
                            'user_info' => $request->user_info,
                            'slogan' => $request->slogan,
                            'user_icon' => $request->user_icon,
                            'contact_banner' => $request->contact_banner,
                            'facebook' => $request->facebook,
                            'twitter' => $request->twitter,
                            'instagram' => $request->instagram,
                            'whatsapp' => $request->whatsapp,
                            'contact' => $request->contact,
                            'contact_name' => $request->contact_name,
                            'gallery' => json_encode($gal),
                            'test_name1' => $request->test_name1,
                            'test_desc1' => $request->test_desc1,
                            'testPhoto1' => $request->testPhoto1,
                            'test_name2' => $request->test_name2,
                            'test_desc2' => $request->test_desc2,
                            'testPhoto2' => $request->testPhoto2,
                            'test_name3' => $request->test_name3,
                            'test_desc3' => $request->test_desc3,
                            'testPhoto3' => $request->testPhoto3,
                            'fact_title1' => $request->fact_title1,
                            'fact_photo1' => $request->fact_photo1,
                            'fact_title2' => $request->fact_title2,
                            'fact_photo2' => $request->fact_photo2,
                            'fact_title3' => $request->fact_title3,
                            'fact_photo3' => $request->fact_photo3,

                        ]
                    );
                    User::where('id',$user_id)->update(['slug'=>$slug]);
                }else{
                    $name="General Setting";
                    $update=ProfileSetting::where('id',$id)->update(
                        [
                            'facebook' => $request->facebook,
                            'icon' => $request->icon,
                            'logo' => $request->logo,
                            'logo_tranparent' => $request->logo_tranparent,
                            'contact_banner' => $request->contact_banner,
                            'twitter' => $request->twitter,
                            'instagram' => $request->instagram,
                            'whatsapp' => $request->whatsapp,
                            'contact' => $request->contact,
                            'contact_name' => $request->contact_name,
                            'site_title'=>$request->site_title,
                            'site_desc'=>$request->site_desc,
                           
                        ]
                    );
                    $map=Map::where('id',1)->update( ['map_key'=>$request->map_key]);
                }

                   
               

                if($update){
                    return back()->with('pass', $name.' updated Successfully...!'); 
                }else{
                    return back()->with('fail', 'Error in updation of Profile'); 
                }
            
    }
    public function getpasswordPage(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : User Authentication";
        return view('admin.user.changepassword',compact('title'));
    }
    public function changePassword(Request $request){
        $id=Auth::user()->id; 
            $validator = Validator::make($request->all(), [
    
                'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
                'password_confirmation' => 'min:6',

                ],
                [

                'password.min'=>'Password should be minimum 6 characters',
                'password.required_with'=>'Re Password should be Match with password',
     
                ]
            );
             if ($validator->fails()) {
                $html = "<ul style='list-style: none;'>";
                  $message = $validator->messages()->get('*');
                  foreach($message as $error) {
                      $html .= "<li>$error[0]</li>";
                    }
                    $html .= "</ul>";
                
                Alert::html('Fail during the changing password!', $html, 'error');
                return redirect()->back();
                
            }else{
                $password=Hash::make($request->password);
                $update=User::where('id',$id)->update(
                        [
                            'password' => $password,

                        ]
                    );
                if($update){
                    return back()->with('pass', 'Password is now changed Successfully...!'); 
                }else{

                    return back()->with('fail', 'Error in changing password'); 
                }
            }     
    }
    
}
