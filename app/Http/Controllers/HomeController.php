<?php
namespace App\Http\Controllers;

use App\Mail\ForgotPassword;
use Alert;
use App\Models\Amenities;
use App\Models\BHK;
use App\Models\Category;
use App\Models\SquareYard;
use App\Models\City;
use App\Models\FindNearBy;
use App\Models\Furnishing;
use App\Models\Package;
use App\Models\Page;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Property;
use App\Models\Role;
use App\Models\State;
use App\Models\FavouriteProperty;
use App\Models\User;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Session;
use File;
use Auth;
use Helper;


class HomeController extends Controller
{

    public function home(Request $request)
    {
        $slug = substr($request->slug, 0, -12);
        if (!empty($slug)) {
            $request->session()->forget('location_data');
            $city = City::where('slug', $slug)->first();
            if ($city) {
                $city_id = $city->district_id;
                $name = $city->districts;
            } else {
                $city_data = Helper::getLocation();
                $city = City::where('districts', $city_data)->first();
                $city_id = $city->district_id;
                $name = $city->districts;
            }
        } else {
            $city_data = Helper::getLocation();
            $city = City::where('districts', $city_data)->first();
            $city_id = $city->district_id;
            $name = $city->districts;
        }

        $locations = [];

        $project_data = Project::select('projects.id', 'projects.*', 'states.state_id', 'states.state', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon', 'profile_setting.contact')->join('states', 'states.state_id', '=', 'projects.state_id')->join('districts', 'districts.district_id', '=', 'projects.city_id')->join('users', 'users.id', '=', 'projects.user_id')->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')->where('city_id', $city_id)->get();

        $amenities_data = Amenities::get();
        $furnishing_data = Furnishing::get();
        $bhk_data = BHK::get();
        $category_data = Category::get();
        $city_data_allow=City::where("is_allowed", "ALLOWED")->get();
        
        $featured_property_data = Property::select('properties.*', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon', 'profile_setting.contact', 'user_media.file_name as user_image', 'feature_media.file_name as feature_image')
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('users', 'users.id', '=', 'properties.user_id')
        ->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
        ->join('media_files as user_media', function($join) {
            $join->on('user_media.id', '=', 'profile_setting.user_icon');
        })
        ->join('media_files as feature_media', function($join) {
            $join->on('feature_media.id', '=', 'properties.feature_img');
        })
        ->where('properties.city_id', $city_id)
        ->where('properties.is_featured', 1)
        ->limit(6)->get();
        
        
        $recent_property_data = Property::select('properties.*', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon','profile_setting.contact', 'user_media.file_name as user_image', 'feature_media.file_name as feature_image')
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('users', 'users.id', '=', 'properties.user_id')
        ->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
        ->join('media_files as user_media', function($join) {
            $join->on('user_media.id', '=', 'profile_setting.user_icon');
        })
        ->join('media_files as feature_media', function($join) {
            $join->on('feature_media.id', '=', 'properties.feature_img');
        })
        ->where('properties.city_id', $city_id)
        ->orderBy('properties.created_at', 'desc')
        ->limit(6)->get();
        
        
         $popular_property_data = Property::select('properties.*', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon', 'profile_setting.contact', 'user_media.file_name as user_image', 'feature_media.file_name as feature_image')
        ->join('districts', 'districts.district_id', '=', 'properties.city_id')
        ->join('users', 'users.id', '=', 'properties.user_id')
        ->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')
        ->join('media_files as user_media', function($join) {
            $join->on('user_media.id', '=', 'profile_setting.user_icon');
        })
        ->join('media_files as feature_media', function($join) {
            $join->on('feature_media.id', '=', 'properties.feature_img');
        })
        ->where('properties.city_id', $city_id)
        
        ->limit(6)->get();
        

        $title = "Key Property: Home";
        $data['location'] =  'homepage';
        $data['title'] =  $title;
        $data['name'] =  $name;
        $data['city_name'] =  $name;
        $data['featured_property_data'] =  $featured_property_data;
        $data['recent_property_data'] =  $recent_property_data;
        $data['popular_property_data'] =  $popular_property_data;
        Session::put('location_data', $city);
        return view('front.home', compact('locations', 'project_data', 'city', 'amenities_data', 'furnishing_data', 'bhk_data', 'category_data', 'city_data_allow'), $data);
    }


    public function login(Request $request)
    {
        $title = "Keyproperty.in : Login Page";
        $ref = "";
        if (request()->has('ref'))
        {
            $ref = $request->input('ref');
        }
        if (request()->has('redirect'))
        {
            $redirect = Helper::simple_crypt($request->input('redirect'), 'd');
            Session::put('redirect', $redirect);
        }
        if (request()->has('proj'))
        {
            Session::put('proj', $request->input('proj'));
        }
        if (request()->has('pid'))
        {
            Session::put('pid', $request->input('pid'));
        }
        return view('front.login', compact('title', 'ref')); 
    }

    public function forgot_password()
    {
        $title = "Keyproperty.in : Forgot Password";
        return view('front.forgot_password', compact('title'));
    }

    // fixed by rashmil on 3rd Feb
    public function sendResetOtp(Request $request)
    {
        $response = array();
        Session::put('resetOTPStatus', '');
        $phone = $request->input('phone');
        $user = User::where('phone', $phone)->first();
        if (!$user) {
            $response['action'] = 'MOBILE_NOT_EXIST';
            $response['message'] = 'Mobile Not Exist';
            return $response;
        }

        $otp = rand(1111, 9999);
        if (Auth::user()) {
            $response['action'] = 'ALREADY_LOGGEDIN';
        } else {
            Session::put('resetOTP', Helper::simple_crypt($otp));
            Session::put('resetMobile', $phone);
            Helper::send_sms($phone, $otp, 'signup');
            $response['action'] = 'OTP_SENT';
        }
        return $response;
    }

    public function resendResetOtp(Request $request)
    {
        $phone = $request->phone;
        $otp = rand(1111, 9999);
        $response = array();
        Helper::send_sms($phone, $otp, 'signup');
        $otp = Helper::simple_crypt($otp);
        Session::put('resetOTP', Helper::simple_crypt($otp));
        Session::put('resetMobile', $phone);
        $response['action'] = 'OTP_RESENT';
        Session::put('resetOTPStatus', '');
        return $response;
    }
    
    public function verifyResetOtp(Request $request)
    {
        $otp = $request->otp;
        $session_otp = Session::get('resetOTP');
        if (Helper::simple_crypt($otp) == $session_otp) {
            $mobile =  Session::get('resetMobile');
            $user = User::where('phone', $mobile)->first();
            if ($user)
            {
                $response = array();
                $response['action'] = 'OTP_MATCHED';
                $response['message'] = 'OTP Matched';
                Session::put('resetOTPStatus', $response['action']);
                return $response;
            } else {
                $response = array();
                $response['action'] = 'NOT_MATCHED';
                $response['message'] = 'Invalid OTP';
                Session::put('resetOTPStatus', $response['action']);
                return $response;
            }
        } else {
            $response = array();
            $response['action'] = 'NOT_MATCHED';
            $response['message'] = 'Invalid OTP, Please enter correct OTP.';
            return $response;
        }
    }

    public function reset_password_submit(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6',
        ],
            [
                'password.min' => 'New Password should be minimum 6 characters',
                'password.required_with' => 'Confirm Password should be Match with New password',
            ]
        );

        if ($validator->fails()) {
            $html = "<ul style='list-style: none;'>";
            $message = $validator->messages()->get('*');
            foreach ($message as $error)
            {
                $html .= "<li>$error[0]</li>";
            }
            $html .= "</ul>";
            Alert::html('Error in Password Reset', $html, 'error');
            return redirect()->back();
        } 

        if($request->password!=$request->password_confirmation)
        {
            return redirect()->back()->with('error', 'Password and Confirm Password are not same.');
        }

        $resetOTPStatus =  Session::get('resetOTPStatus');
        if($resetOTPStatus != 'OTP_MATCHED')
        {
            return redirect()->back()->with('error', 'OTP Not Matched');
        }

        $phone =  Session::get('resetMobile');
        $user = User::where('phone', $phone);
        if ($user->count()==0)
        {
            return redirect()->back()->with('error', 'Invalid Mobile No');
        }

        $password = Hash::make($request->password);
        $user = $user->first();
        $updateCount = User::where('id', $user->id)->update(['password' => $password]);
        if($updateCount > 0 )
        {
            return redirect()->route('login')->with('success', 'Password has been reset Succesfully');
        }
    }

    public function register()
    {
        $title = "Keyproperty.in : User Register";
        $role_data = Role::where('id', '!=', 1)->get();
        Session::put('loginOTP', '');
        Session::put('action', '');
        Session::put('loginMobile', '');
        return view('front.register', compact('title', 'role_data'));
    }
    // public function register_user(Request $request)
    // {
    //     $request_data = $request->all();
    //     $email = $request->input('email');
    //     $password = $request->input('password');
    //     $role_id = $request->input('role_id');

    //     $is_email = User::where('email', $email)->where('role_id', $role_id)->exists();
    //     $is_password = User::where('password', $password)->exists();
    //     if ($is_email) {
    //         return redirect()->back()->with('fail', 'Email is already in use.');
           
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|min:3',
    //         'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
    //         'password_confirmation' => 'min:6',
    //         'phone' => 'required|min:10|max:10',
    //         'email' => 'required|email|unique:users',
    //         'role_id' => 'required',
    //     ],
    //         [

    //             'name.min' => 'Name should be minimum 3 characters',
    //             'email.unique' => 'Email is already exits in our records',
    //             'phone.required' => 'Enter a Valid 10 digit Mobile No.',
    //             'captchaR.captcha' => 'Invalid Registration captcha code.',
    //             'password.min' => 'Password should be minimum 6 characters',
    //             'password.required_with' => 'Re Password should be Match with password',

    //         ]
    //     );
    //     if ($validator->fails()) {
    //         $html = "<ul style='list-style: none;'>";
    //         $message = $validator->messages()->get('*');
    //         foreach ($message as $error)
    //         {
    //             $html .= "<li>$error[0]</li>";
    //         }
    //         $html .= "</ul>";
    //         Alert::html('Fail during the creation!', $html, 'error');
    //         return redirect()->back();

    //     } else {
    //         $title = $request->title;
    //         $slug = Str::slug($title, '-');
            
    //         $password = Hash::make($request->password);
    //         $pkg_data = Package::where('is_paid', 0)->first();
    //         $no_of_user = $pkg_data->user_count;
    //         $no_of_posting = $pkg_data->posting_count;
    //         $user = array(

    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'password' => $password,
    //             'role_id' => $request->role_id,
    //             'phone' => $request->phone,
    //             'is_allowed_user' => $no_of_user,
    //             'is_allowed_posting' => $no_of_posting,
               
    //             'status' => 1,

    //         );
            
    //         $insert = User::create($user);
    //         $user_id = $insert->id;
    //         $userData = array(
    //             'user_id' => $user_id,
    //             'title' => $title,
    //             'slug' => $slug,

    //         );
    //         if ($insert) {
    //             $profile = ProfileSetting::create($userData);
    //             return redirect()->back()->with('pass', 'Registration is now done Successfully...!');
    //         } else {

    //             return redirect()->back()->with('fail', 'User is already exists or not Valid Data');
    //         }
    //     }

    // }


public function register_user(Request $request)
{
    $validator = Validator::make($request->all(), [
        'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
        'password_confirmation' => 'min:6',
        'phone' => 'required|min:10|max:10',
        'tnc' => 'required',
        'role_id' => 'required',
    ],
        [
            'name.min' => 'Name should be minimum 3 characters',
            'phone.required' => 'Enter a Valid 10 digit Mobile No.',
            'password.min' => 'Password should be minimum 6 characters',
            'password.required_with' => 'Re Password should be Match with password',
            'tnc.required' => 'Accept the Terms & Condition Checkbox',
        ]
    );

    if ($validator->fails()) {
        Alert::html('Fail during the creation!', implode('<br>', $validator->errors()->all()), 'error');
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $email = $request->input('email');
    $phone = $request->input('phone');
    $role_id = $request->input('role_id');

    if (Session::get('registerOTP') != 'OTP_MATCHED') {
        Alert::html('OTP mismatch', 'OTP does\'t Match', 'error');
        return redirect()->back()->withErrors($validator)->withInput();
    }

    if (Session::get('registerMobile') != $phone) {
        Alert::html('Mobile mismatch', 'Mobile does\'t Match', 'error');
        return redirect()->back()->withErrors($validator)->withInput();
    }

    if(isset($email))
    {
        $is_email = User::where('email', $email)->exists();
        if ($is_email)
        {
            Alert::html('Singup Error', 'Email ID Already Exist', 'error');
            return redirect()->back()->with('fail', 'Email ID Already Exist');
        }
    }

    
    $is_phone = User::where('phone', $phone)->exists();
    if ($is_phone) {
        Alert::html('Singup Error', 'Mobile No. Already Exist', 'error');
        return redirect()->back()->with('fail', 'Mobile No. Already Exist.');
    }


    $title = $request->title;
    $slug = Str::slug($title, '-');
    $password = Hash::make($request->password);

    $pkg_data = Package::where('is_paid', 0)->first();
    $no_of_user = $pkg_data->user_count;
    $no_of_posting = $pkg_data->posting_count;

    $user = [
        'name' => $request->name,
        'email' => $email,
        'password' => $password,
        'city' => $request->city,
        'role_id' => $request->role_id,
        'phone' => $request->phone,
        'is_allowed_user' => $no_of_user,
        'is_allowed_posting' => $no_of_posting,
        'status' => 1,
    ];

    $insert = User::create($user);

    if ($insert) {
        $user_id = $insert->id;
        $userData = [
            'user_id' => $user_id,
            'title' => $title,
            'slug' => $slug,
        ];
        $profile = ProfileSetting::create($userData);

        Session::put('registerOTP', '');
        Session::put('loginMobile', '');
        Session::put('registerMobile', '');
        return redirect()->route('login')->with('pass', 'Sign up successful!');
    } else {
        return redirect()->back()->with('fail', 'User already exists in our System')->withInput();
    }
}

    public function autocompleteSearch(Request $request)
    {
        $query = $request->get('query');
        $filterResult = City::where('districts', 'LIKE', '%' . $query . '%')->where('is_allowed', 'ALLOWED')->get();
        return response()->json($filterResult);
    }
    public function page(Request $request)
    {
        $slug = $request->segment(2);
        $data = Page::where('slug', $slug)->first();
        $title = $data->title;
        return view('front.page', compact('title', 'data'));
    }
    public function plans(Request $request)
    {
        $plans = Package::get();
        $title = "Plans";
        return view('front.plans', compact('title', 'plans'));
    }

    public function import_square(Request $request)
    {
        $path_load = '/uploads/media/';
        
        // echo rand();
        // if (!File::isDirectory(base_path() . '/public/uploads/' . $path_load)) {
        //     // File::makeDirectory(base_path() . '/public/uploads/' . $destination, 0777, true, true);
        // }
        $icon  = '222222.png';
        
        // $contents = Storage::disk('s3')->get($icon);
        
        $url ='https://static.squareyards.com/resources/images/pune/tn-projectflagship/tn-flagshipimg2.jpg';
        $url = html_entity_decode($url);
        $path = $path_load . $icon;
        $contents=   Storage::disk('s3')->put($path, file_get_contents($url));
        
        echo 'https://d1fz7suvacs8t.cloudfront.net/uploads/media/'.$icon;
        
        
        
        // echo $u = 'https://keyproperty.in/uploads/media/419170643551612.png';
        // $contents = Helper::download_image_wasabi($u, $path_load, $icon);

         exit;
        
        $property = Property::whereNull('city_id')->get();
        foreach ($property as $row) {
            $page_url = $row->page_url;
            $c = DB::table('projects_bak_done2')->select('prjcity')->where('pageUrl', $page_url);

            //  projects_bak_done
            //  projects_bak_done2
            if ($c->count() == 1) {
                $prjcity_data = $c->first();
                echo $prjcity = $prjcity_data->prjcity;
                echo $city_id = Helper::fetchCity_id($prjcity);
                // echo 'Row ID'.$row->id;
                // echo "<bR>";
                // echo 'Page URL'. $page_url;
                // echo "<bR>";
                // echo 'City Id'. $city_id;
                // echo "<bR>";
                // exit;
                $update = Property::where('id', $row->id)->update(
                    [
                        'city_id' => $city_id,
                    ]
                );

            }
        }
        return "City Mapping";
    }
    
    
    
    public function city_mapping(Request $request)
    {
        $property = Property::whereNull('city_id')->get();
        foreach ($property as $row) {
            $page_url = $row->page_url;
            $c = DB::table('projects_bak_done2')->select('prjcity')->where('pageUrl', $page_url);

            //  projects_bak_done
            //  projects_bak_done2
            if ($c->count() == 1) {
                $prjcity_data = $c->first();
                echo $prjcity = $prjcity_data->prjcity;
                echo $city_id = Helper::fetchCity_id($prjcity);
                // echo 'Row ID'.$row->id;
                // echo "<bR>";
                // echo 'Page URL'. $page_url;
                // echo "<bR>";
                // echo 'City Id'. $city_id;
                // echo "<bR>";
                // exit;
                $update = Property::where('id', $row->id)->update(
                    [
                        'city_id' => $city_id,
                    ]
                );

            }
        }
        return "City Mapping";
    }

    public function import_square_img(Request $request)
    {
        
        if ($request->has('limit')) {
            $limit = $request->input('limit');
        } else {
            $limit =5;
        }

        $properties = Property::limit($limit)->get();
        $project_data = $properties;
        $temp = array();
        foreach ($project_data as $row) {
            $row->slug;
            $arrayWithNull = $row->image_raw;
            $arrayWithNull = json_decode($arrayWithNull);
            
            $filteredArray = array_filter($arrayWithNull, function ($value) {
                return $value !== null;
            });
            $indexedArray = array_values($filteredArray);
            $indexedArray = json_encode($indexedArray);

            $row->image_raw = $indexedArray;

            $gallery_array = Helper::insertGalleryWasabi($row->image_raw);
            if (count($gallery_array) > 0) {
                $feature_img = $gallery_array[0];
            } else {
                $feature_img = null;
            }
            
            
            var_dump($gallery_array);
            exit;
            $gallery_array = json_encode($gallery_array);
            $update_data = ['image_raw' => null, 'gallery' => $gallery_array, 'feature_img' => $feature_img];
            Property::where('id', $row->id)->update($update_data);
        }
    }

    // public function city_mapping(Request $request)
    // {

    //     $projects = DB::table('projects_bak')->select('prjcity')->distinct()->orderBy('prjcity', 'asc');
    //     $project_data = $projects->get();
    //     $temp = array();
    //     foreach ($project_data as $row) {
    //         if (isset($row)) {

    //             $c = City::where('districts', $row->prjcity)->count();
    //             if ($c == 0) {
    //                 echo $row->prjcity;
    //                 echo "<br>";
    //                 $data = array(
    //                     'districts' => $row->prjcity,
    //                     'slug' => Str::slug($row->prjcity, '-'),
    //                 );
    //                 $insert = City::create($data);
    //             }
    //         }
    //     }
    //     return "City Mapping";
    // }

    public function import_square_backup(Request $request)
    {
        if ($request->has('limit')) {
            $limit = $request->input('limit');
        } else {
            $limit = 500;
        }

        if ($request->has('reload')) {
            $reload = $request->input('reload');
        } else {
            $reload = false;
        }

        $projects = DB::table('projects_bak')->where('is_imported', 0)->limit($limit);

        $project_data = $projects->get();
        $temp = array();
        foreach ($project_data as $row) {

            // $gallery_array=Helper::insertGallery($row->pro_image);
            // if(count($gallery_array)>0)
            // {
            //     $feature_img=$gallery_array[0];
            // }
            // else
            // {
            //     $feature_img=null;
            // }
            // $gallery_array=json_encode($gallery_array);

            $Amenities = json_encode(Helper::insertAmeties($row->Amenities));

            $user_id = 1;
            $data = [
                'gallery' => null,
                'feature_img' => null,
                'image_raw' => $row->pro_image,
                'amenties' => $Amenities,
                'video_file' => $row->dev_videopath,
                'address' => $row->prjsublocation,
                'city_id' => Helper::fetchCity_id($row->prjcity),
                'project_developer' => $row->prjdeveloper,
                'project_size' => $row->prjsize,
                'low_cost' => $row->prjlowCostText,
                'high_cost' => $row->prjhighCostText,
                'title' => $row->projectName,
                'slug' => Helper::createSlug($row->projectName),
                'page_url' => $row->pageUrl,
                'map_lat' => $row->hd_plat,
                'map_lng' => $row->hd_plang,
                'min_price' => $row->hd_minPrice,
                'def_price' => $row->hd_maxPrice,
                'square' => $row->hd_minArea,
                'area' => $row->hd_maxArea,
                'possession' => Helper::possessionStatus($row->project_status),
                'total_unit' => $row->total_units,
                'project_area' => $row->project_area,
                'why_choose' => $row->why_arr,
                'rera_reg' => $row->project_rera_reg,
                'short_content' => $row->projectinfo,
                'price_list' => $row->priceListTable,
                'content' => $row->projectDescription,
                'unit_section' => $row->unitSection,
                'specification' => $row->Specifications,
                'connect_road' => $row->connectingRoads,
                'builder_logo' => $row->builder_logo,
                'user_id' => $user_id,
                'property_type' => "Sale",
                'created_at' => now(),
                'updated_at' => now(),

            ];

            //  echo "<pre>";
            // print_r($data);

            DB::table('properties')->insert($data);

            $update_data = ['is_imported' => 1];
            DB::table('projects_bak')->where('id', $row->id)->update($update_data);

        }

        if ($request->has('reload')) {
            return redirect()->to('/import_square');
        } else {
            return "Import Square";
        }
    }

    public function find_near_by()
    {
        // if (empty(Auth::user()->email)) {
            $title = "Keyproperty.in : Find Near By";
            return view('front.findNearBy', compact('title'));
        // } else {
        //     return redirect()->back()->with('error', 'Please first create your account');
        // }
    }

    public function find_near_by_save(Request $request)
    {
        $title = 'Make Payment';
        $reference_id = date('dmyhis') . rand(1111, 9999);
        $propertyRequest = FindNearBy::create([
            'name'=> $request->input('name'),
            'email'=> $request->input('email'),
            'phone' => $request->input('phone'),
            'action_type' => $request->input('action_type'),
            'rent_type' => $request->input('rent-type'),
            'city' => $request->input('city'),
            'property_type' => $request->input('property_type'),
            'residential_type' => $request->input('residential-type'),
            'bedroom_type' => $request->input('bedroom_type'),
            'commercial_type' => $request->input('commercial_type'),
            'size' => $request->input('size'),
            'budget' => $request->input('budget'),
            'reference_id' => $reference_id,
        ]);

        $existingRecord = FindNearBy::where('phone', $propertyRequest->phone)->first();
        if ($existingRecord == '') {
            return redirect()->back();
        }
        return view('front.paymentByRazorpay', compact('title', 'propertyRequest'));
    }

    // public function payment(Request $request)
    // {
    //     $title = 'Pay Now';
    //     return view('front.payment', compact('title'));
    // }

    public function raz_customer_payment(Request $request)
    {
        $data = [];
        $data['user_id'] = $request->reference_id;
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['mobile'] = $request->phone;
        $data['amount'] = 500;
        $amount =  $data['amount'] * 100;
        // $txnid = 'order_' . date('dmyhis') . random_int(11111, 99999);
        // $data['txnid'] = $txnid;
        $data['productinfo'] = 'Keyproperty Lead Payment';
        $RAZPAY_KEY = env('RAZORPAY_KEY');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.razorpay.com/v1/orders',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{ "amount": ' . $amount . ',  "currency": "INR"}',
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Basic cnpwX3Rlc3RfdFliZkphR2dhN1RwcE46WVRsTVVPWjMzNjVndEtwVExJdUxKM3N3'],
        ]);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $output = curl_exec($ch);
        curl_close($ch);
        
        $output = json_decode($output, true);
        $rz_order_id = $output['id'];
        $data['txnid'] =  $output['id'];
        $data['payment_gateway'] = 'RAZORPAY';
        $insert = PaymentTransaction::create($data);
        $data['RAZPAY_KEY'] = $RAZPAY_KEY;
        $data['rz_order_id'] = $rz_order_id;
        unset($data['payment_gateway']);
        unset($data['hash']);
        unset($data['user_id']);
        $data['Success'] = true;
        return $data;
    }

    public function raz_customer_payment_success(Request $request)
    {
        $user_id = $request->reference_id;

        DB::beginTransaction();
        /* PG DATA CAPTURED */
        $pg_response = $request->all();

        $pg_response = '';

        $RAZPAY_SECRET = env('RAZORPAY_SECRET');
        $razorpay_payment_id = $request->payment_id;
        $razorpay_order_id = $request->order_id;
        $razorpay_signature = $request->signature;
        $txnid = $razorpay_order_id;

        $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, $RAZPAY_SECRET);

        $status = 'failed';
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.razorpay.com/v1/orders/' . $razorpay_order_id . '/payments',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Basic cnpwX3Rlc3RfdFliZkphR2dhN1RwcE46WVRsTVVPWjMzNjVndEtwVExJdUxKM3N3'],
        ]);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $output = curl_exec($ch);
        curl_close($ch);
        $output = json_decode($output, true);

        $payment_data = $output['items'];

        foreach ($payment_data as $pdata) {

            $payment_status = $pdata['status'];

            if ($payment_status == 'captured') {
                $razorpay_payment_id = $pdata['id'];
                $mode = 'Razorpay';
                $status = 'success';
                $transaction = PaymentTransaction::where('user_id', $user_id)
                    ->where('txnid', $txnid)
                    ->first();
                $mobile = $transaction->mobile;
                $email = $transaction->email;
                $name = $transaction->name;
                $amount = $transaction->amount;
            }
        }

        $bank_ref_num = $razorpay_payment_id;

        if (!isset($user_id)) {
            echo 'User ID not found in session';
            exit();
        } else {
            // echo $user_id;
        }
        PaymentTransaction::where(['txnid' => $txnid])->update([
            'pg_txn' => $razorpay_payment_id,
            'hash' => $razorpay_signature,
            'status' => 'success',
            'note' => json_encode($pg_response),
        ]);

        DB::commit();
        Session::put('hash', '');
        Session::put('txnid', '');

        $response = [];
        $response['Success'] = true;
        // $response['id'] = $booking->id;
        $response['message'] = 'Payment done Succesfully';
        // $response['print_url'] = route('ticket_booked', $booking_id_str);
        return $response;
    }

    public function payment_fail_rz(Request $request)
    {
        // dd($request->all());
        $pg_response = $request->all();
        $user_id = $request->reference_id;

        $txnid = $request->txnid;
        $note = json_encode($pg_response); 

        // CustomerCart::where('user_id', $user_id)->delete();

        $payment = PaymentTransaction::where(['txnid' => $txnid])
            ->whereNull('status')
            ->update([
                'status' => 'failed',
                'note' => $note,
            ]);
        if ($payment) {
            $response['Failed'] = true;
            $response['url'] = route('payment_fail_print', simple_crypt($txnid));
            return $response;
        }
    }

    public function delete_duplicate()
    {
        // Find duplicate slugs and soft delete them
        $duplicateProperties = User::select('phone')
        ->selectRaw('COUNT(*) AS occurrences')
        ->groupBy('phone')
        ->havingRaw('COUNT(*) > 1')
        ->get();

        foreach ($duplicateProperties as $duplicateProperty) {
            $phone = $duplicateProperty->phone;
            $user_data = User::where('phone', 'like', $phone)
                ->orderBy('id', 'asc')
                ->skip(1)
                ->take(100)
                ->get();
            foreach($user_data as $user)
            {
                User::where('id', $user->id)->delete();
            }
        }
    }
}