<?php
namespace App\Http\Controllers;

use Alert;
use App\Models\Amenities;
use App\Models\BHK;
use App\Models\Category;
use App\Models\City;
use App\Models\Furnishing;
use App\Models\Package;
use App\Models\Page;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\Property;
use App\Models\Role;
use App\Models\FindNearBy;
use App\Models\State;
use App\Models\User;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Session;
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

        $locations = Property::select('properties.title as location', 'properties.map_lat as latitude', 'properties.map_lng as longitude', 'districts.districts as city', 'users.name', 'properties.bhk_id', 'properties.slug', 'properties.id as property_id', 'properties.def_price')->join('districts', 'districts.district_id', '=', 'properties.city_id')->join('users', 'users.id', '=', 'properties.user_id')->where('city_id', $city_id)->get();

        $locations = $locations->map(function ($item, $key) {
            return [$item->location, $item->latitude, $item->longitude, $item->city, $item->state, $item->name, $item->bhk_id, $item->property_id, $item->slug, $item->def_price];
        });

        $project_data = Project::select('projects.id', 'projects.*', 'states.state_id', 'states.state', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon', 'profile_setting.contact')->join('states', 'states.state_id', '=', 'projects.state_id')->join('districts', 'districts.district_id', '=', 'projects.city_id')->join('users', 'users.id', '=', 'projects.user_id')->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')->where('city_id', $city_id)->get();

        $amenities_data = Amenities::get();
        $furnishing_data = Furnishing::get();
        $bhk_data = BHK::get();
        $category_data = Category::get();

        $property_data = Property::select('properties.id', 'properties.*', 'districts.district_id', 'districts.districts', 'users.id as uid', 'users.name', 'users.email', 'profile_setting.whatsapp', 'profile_setting.user_icon')->join('districts', 'districts.district_id', '=', 'properties.city_id')->join('users', 'users.id', '=', 'properties.user_id')->join('profile_setting', 'profile_setting.user_id', '=', 'users.id')->where('properties.city_id', $city_id)->limit(50)->get();

        $title = "Key Property: Home";
        Session::put('location_data', $city);
        return view('front.home', compact('title', 'locations', 'project_data', 'city', 'name', 'amenities_data', 'furnishing_data', 'bhk_data', 'category_data', 'property_data'));
    }
    public function login()
    {
        $title = "Keyproperty.in : Login Page";
        return view('front.login', compact('title'));
    }
    public function register()
    {

        $title = "Keyproperty.in : User Register";
        $role_data = Role::where('id', '!=', 1)->get();
        return view('front.register', compact('title', 'role_data'));
    }
    public function register_user(Request $request)
    {

        $request_data = $request->all();
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6',
            'email' => 'required|email|unique:users',
            'role_id' => 'required',
        ],
            [

                'name.min' => 'Name should be minimum 3 characters',
                'email.unique' => 'Email is already exits in our records',
                'captchaR.captcha' => 'Invalid Registration captcha code.',
                'password.min' => 'Password should be minimum 6 characters',
                'password.required_with' => 'Re Password should be Match with password',

            ]
        );
        if ($validator->fails()) {
            $html = "<ul style='list-style: none;'>";
            $message = $validator->messages()->get('*');
            foreach ($message as $error) {
                $html .= "<li>$error[0]</li>";
            }
            $html .= "</ul>";

            Alert::html('Fail during the creation!', $html, 'error');
            return redirect()->back();

        } else {
            $password = Hash::make($request->password);
            $pkg_data = Package::where('is_paid', 0)->first();
            $no_of_user = $pkg_data->user_count;
            $no_of_posting = $pkg_data->posting_count;
            $user = array(

                'name' => $request->name,
                'email' => $request->email,
                'password' => $password,
                'role_id' => $request->role_id,
                'is_allowed_user' => $no_of_user,
                'is_allowed_posting' => $no_of_posting,
                'status' => 1,

            );
            $insert = User::create($user);
            $user_id = $insert->id;
            $userData = array(
                'user_id' => $user_id,

            );
            if ($insert) {
                $profile = ProfileSetting::create($userData);
                return redirect()->back()->with('pass', 'Registration is now done Successfully...!');
            } else {

                return redirect()->back()->with('fail', 'User is already exists or not Valid Data');
            }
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
            $limit = 400;
        }

        $properties = Property::whereNull('gallery')->whereNotNull('image_raw')->limit($limit);
        $project_data = $properties->get();
        $temp = array();
        foreach ($project_data as $row) {
            echo $row->slug;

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
            $gallery_array = json_encode($gallery_array);
            $update_data = ['image_raw' => null, 'gallery' => $gallery_array, 'feature_img' => $feature_img];
            Property::where('id', $row->id)->update($update_data);
        }
    }

    public function city_mapping(Request $request)
    {

        $projects = DB::table('projects_bak')->select('prjcity')->distinct()->orderBy('prjcity', 'asc');
        $project_data = $projects->get();
        $temp = array();
        foreach ($project_data as $row) {
            if (isset($row)) {

                $c = City::where('districts', $row->prjcity)->count();
                if ($c == 0) {
                    echo $row->prjcity;
                    echo "<br>";
                    $data = array(
                        'districts' => $row->prjcity,
                        'slug' => Str::slug($row->prjcity, '-'),
                    );
                    $insert = City::create($data);
                }
            }
        }
        return "City Mapping";
    }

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
        if(empty(Auth::user()->email)){
            $id = Auth::user()->id;
            $title = "Keyproperty.in : Find Near By";
            return view('front.findNearBy', compact('title','id'));
        } else{
            return redirect()->back()->with('pass','Please first create your account!');
        }
    }
    
    public function find_near_by_save(Request $request)
    {
        $propertyRequest = FindNearBy::create([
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
        ]);

        return redirect()->route('for-payment')->with('pass','Please wait untill your proccess in progress!');
    }

    public function paymentByRazorpay(Request $request)
    {
        dd($request);
        $id = $request->id;
        $title = 'Pay Now';
        return view('front.paymentByRazorpay', compact('title','id'));
    }
    public function paymentByRazorpayStore($id)
    {
        dd($id);
    }
}
