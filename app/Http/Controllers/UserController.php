<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Map;
use App\Models\Media;
use App\Models\Property;
use App\Models\ProfileSetting;
use App\Models\Role;
use App\Models\FavouriteProperty;
use App\Models\RoleModulePermission;
use App\Models\State;
use App\Models\User;
use App\Models\Lead;
use App\Models\Payments;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Helper;
use Alert;
use Redirect;
use Carbon\Carbon;


class UserController extends Controller
{
    function index(Request $request)
    {
        $id=Auth::user()->id;
        $login_user_data=User::select('users.*','roles.name as rname','roles.id as rid')->join('roles','roles.id','=','users.role_id')->where('users.id',$id)->first();
        $role_name=$login_user_data->rname;
        $title=$role_name.": User List";
        if($id==1)
        {
            $user_data=User::select('users.*','roles.name as rname','roles.id as rid','packages.id as pid','packages.name as pname')->join('roles','roles.id','=','users.role_id')->join('packages','packages.id','=','users.pkg_id')->get();
            return view('admin.user.list',compact('title','user_data', 'login_user_data'));
        }
        else
        {
            $user_data=User::select('users.*','roles.name as rname','roles.id as rid')->join('roles','roles.id','=','users.role_id')->where('parent_id',$id)->get();
            return view('admin.user.list',compact('title','user_data', 'login_user_data'));
        }
    }
     
    function edit(Request $request, $id)
    {
        $user=User::findOrFail($id);
        $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.user_id',$id)->first();
        $title=$user->name." : User Profile";
        return view('admin.user.profile',compact('title','profile'));
    }
    
    function profile(Request $request)
    {
        
        $main_user_id=Auth::user()->id;
        $main_data=User::findOrFail($main_user_id);
        $user_id = $request->id;
        $user=User::findOrFail($user_id);
        $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.user_id',$user_id)->first();
        $title="Edit User";
        $data['main_user_id'] = $main_user_id;
        $data['title'] = $title;
        $role_data=Role::where('id','!=','1')->get();
        return view('admin.user.edit',compact('profile', 'user', 'main_data', 'role_data'), $data);
    }
    
    
     function dashboard(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        //admin stats
        $data['property_count'] = Property::count();
        $data['user_count'] = User::count();
        $data['paid_user_count'] = User::where('pkg_id', '>', 1)->count();
        $data['fav_count'] = FavouriteProperty::count();

        //user stats
        $data['listed_property'] = Property::where('user_id', $id)->count();
        $data['my_fav_count'] = FavouriteProperty::where('user_id', $id)->count();

        $payment = Payments::where('status', 'PAID')
            ->where('user_id', $id)
            ->orderBy('payment_date', 'desc')
            ->first();
        if ($payment) {
            $paymentDatePlusOneMonth = Carbon::parse($payment->payment_date)->addMonth();
            if ($paymentDatePlusOneMonth->lte(now())) {
                $package_status = 'active';
            } else {
                $package_status = 'inactive';
            }
        } else {
            $package_status = 'inactive';
        }

        $data['package_status'] = $package_status;
        $data['my_leads'] = Lead::join('properties', 'lead.property_id', '=', 'properties.id')->where('properties.user_id', $id)->count();
        $title=$user->name." : Dashboard";
        return view('admin.dashboard',compact('title','user'), $data);
    }
     function logout(){
        Auth::logout();
        Session::flash('success', 'You have Logged Out Succesfully');
        return redirect()->route('login');
    }
     function general_setting(Request $request){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')->where('profile_setting.id',$id)->first();
        $title=$user->name." : User Details";
        return view('admin.user.detail',compact('title','profile'));
    }
    
    
    
    
     function create()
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
    
    
    public function show($id)
    {
        $user = User::with('role')->where('id', $id)->first();
        $title=$user->name." : View User";
        return view('admin.user.add', compact('title','user'));
    }

     function store(Request $request)
     {
        $id=Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6',
            'phone' => 'required|unique:users',
            'role_id' => 'required',
            ],
            [
            'name.min'=>'Name should be minimum 3 characters',
            'phone.unique'=>'Mobile No. is already exist',
            'password.min'=>'Password should be minimum 6 characters',
            'password.required_with'=>'Re Password should be Match with password',
            ]
        );
        if ($validator->fails())
        {
            $html = "<ul style='list-style: none;'>";
            $message = $validator->messages()->get('*');
            foreach($message as $error) {
                $html .= "<li>$error[0]</li>";
            }
            $html .= "</ul>";
            Alert::html('Fail during the creation!', $html, 'error');
            return redirect()->back();
        }
        else
        {
            $password=Hash::make($request->password);
            $user= array(
                'name'=>$request->name,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'password'=>$password,
                'parent_id'=>$id,
                'role_id'=>$request->role_id
            );
            $insert= User::create($user);;
            if($insert)
            {
                return back()->with('pass', 'User Account Created Succesfully'); 
            }
            else
            {
                return back()->with('fail', 'Some Error in Account Creation, Please try Again.'); 
            }
        }
    }

    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return back()->with('fail', 'User Delete Successfully...!'); 
    }

    function editProfile(Request $request)
    {
       $id=Auth::user()->id;
       $user=User::where('id', $id)->first();
       $profile=ProfileSetting::join('users','users.id','=','profile_setting.user_id')
       ->where('profile_setting.user_id', $id)
       ->first();
       $title=$user->name." : User Profile";
       return view('admin.user.profile',compact('title','profile'));
   }

   function favourite_properties(Request $request)
   {
       $id=Auth::user()->id;
       $properties=FavouriteProperty::join('properties','properties.id','=','favourite_property.property_id')
       ->where('favourite_property.user_id', $id)
       ->select('favourite_property.id as fav_id', 'properties.*')
       ->get();
       $title="Favourite Properties";
       return view('admin.report.favourite_properties',compact('title','properties'));
   }

   function delete_favourite(Request $request)
   {
        $user_id = Auth::user()->id;
        if ($request->has('id'))
        {
            $id = $request->id;
            $id = Helper::simple_crypt($id, 'd');
            $fav = FavouriteProperty::where('id', $id)
                ->where('user_id', $user_id)
                ->firstOrFail(); // Change to firstOrFail() to throw exception if not found
            $fav->delete();
            return Redirect::route('favourite_properties')->with('pass', "Removed from Favourite");
        } else {
            return Redirect::route('favourite_properties');
        }
    }

    function update(Request $request, $id)
    {
        $id  = Helper::simple_crypt($id, 'd');
        $string = $request->gallery;
        $gal=explode(",", $string[0]);
        $page=$request->page;
        $user_id=Auth::user()->id;
        $role_id=Auth::user()->role_id;

        // Start add Code Update Name
        if ($request->has('name')) {
            $user = User::find($id);
            if ($user) {
                $user->name = $request->name;
                $user->save();
            }
        }

        // End add Code Update Name

        if($role_id==1 && isset($request->role_id))
        {
            $site_title=$request->site_title;
            $site_desc=$request->site_desc;
            $update=User::where('id',$id)->update(['role_id' => $request->role_id]);
        }
        else
        {
            $site_title=null;
            $site_desc=null;
        }

        if($page=="profile")
        {
            $name="Profile";
            $titleP=$request->slug;
            $slug=Str::slug($titleP, '-');
            $update=ProfileSetting::where('user_id', $id)->update(
                [
                    'user_info' => addslashes($request->user_info),
                    'slogan' => addslashes($request->slogan),
                    'user_icon' =>  ($request->user_icon),
                    'contact_banner' =>  ($request->contact_banner),
                    'facebook' =>  addslashes($request->facebook),
                    'twitter' =>  addslashes($request->twitter),
                    'instagram' =>  addslashes($request->instagram),
                    'whatsapp' =>  addslashes($request->whatsapp),
                    'contact' =>  addslashes($request->contact),
                    'contact_name' => addslashes($request->contact_name),
                    'gallery' => json_encode($gal),
                    'test_name1' => addslashes($request->test_name1),
                    'test_desc1' => addslashes($request->test_desc1),
                    'testPhoto1' => ($request->testPhoto1),
                    'test_name2' => addslashes($request->test_name2),
                    'test_desc2' => addslashes($request->test_desc2),
                    'testPhoto2' => ($request->testPhoto2),
                    'test_name3' => addslashes($request->test_name3),
                    'test_desc3' => addslashes($request->test_desc3),
                    'testPhoto3' => ($request->testPhoto3),
                    'fact_title1' => addslashes($request->fact_title1),
                    'fact_photo1' => ($request->fact_photo1),
                    'fact_title2' => addslashes($request->fact_title2),
                    'fact_photo2' => ($request->fact_photo2),
                    'fact_title3' => addslashes($request->fact_title3),
                    'fact_photo3' => ($request->fact_photo3),
                ]
            );
            User::where('id', $id)->update(['slug'=>$slug]);
        }
        else
        {
            $name="General Setting";
            $update=ProfileSetting::where('user_id', $id)->update(
                [
                    'facebook' => addslashes($request->facebook),
                    'icon' => ($request->icon),
                    'logo' => ($request->logo),
                    'logo_tranparent' => ($request->logo_tranparent),
                    'contact_banner' => ($request->contact_banner),
                    'twitter' => addslashes($request->twitter),
                    'instagram' => addslashes($request->instagram),
                    'whatsapp' => addslashes($request->whatsapp),
                    'contact' => addslashes($request->contact),
                    'contact_name' => addslashes($request->contact_name),
                    'site_title'=>addslashes($request->site_title),
                    'site_desc'=>addslashes($request->site_desc)
                ]
            );
            $map=Map::where('id',1)->update( ['map_key'=>$request->map_key]);
        }

        if($update)
        {
            return back()->with('pass', $name.' updated Successfully...!'); 
        }
        else
        {
            return back()->with('fail', 'Error in updation of Profile'); 
        }
    }
    
     function getpasswordPage(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : User Authentication";
        return view('admin.user.changepassword',compact('title'));
    }

    
    

     function demo_data(Request $request){
        return view('admin.user.demo_data');
    }
    
     function changePassword(Request $request){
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
