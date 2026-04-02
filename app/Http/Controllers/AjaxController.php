<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\User;
use App\Models\Property;
use App\Models\Category;
use App\Models\FavouriteProperty;
use App\Models\PromoCode;
use App\Models\RoleModulePermission;
use App\Models\Package;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Crypt;
use Auth;
use Exception;
use Session;
use Helper;

class AjaxController extends Controller
{
    public function get_city_status(Request $request)
    {
        $id = $request->id;
        $data = City::where('district_id', $id)->first();
        $status = $data->status;
        if ($status == 1) {
            City::where('district_id', $id)->update(['status' => 0]);
            return $status = 0;
        } else {
            City::where('district_id', $id)->update(['status' => 1]);
            return $status = 1;
        }
    }
    public function get_user_block(Request $request)
    {
        $id = $request->id;
        $data = User::where('id', $id)->first();
        $status = $data->status;
        if ($status == 1) {
            User::where('id', $id)->update(['status' => 0]);
            return $status = 0;
        } else {
            User::where('id', $id)->update(['status' => 1]);
            return $status = 1;
        }
    }
    public function fetchCity(Request $request)
    {
        $state_id = $request->state_id;
        $city_data = City::where('state_id', $state_id)->get();
        echo '<select name="city_id" id="city_id" class="form-control" required="true">';
        echo '<option value="">-- Please Choose City --</option>';
        foreach ($city_data as $city) {
            echo '<option value="' . $city->district_id . '">' . $city->districts . '</option>';
        }
        echo '</select>';
    }

    public function fetchCityData(Request $request)
    {
        $state_id = $request->state_id;
        $city_data = City::select('district_id', 'districts')->where('state_id', $state_id)->get();
        if ($city_data) {
            return $city_data;
        }
    }


    public function getCity(Request $request)
    {
        $key = $request->key;
        $city_data = City::where('districts', 'like', '%' . $key . '%')->get();
        foreach ($city_data as $city) {
            if ($city->icon) {
                $url = url('/') . '/uploads/icon/' . $city->icon;
            } else {
                $url = url('/') . '/uploads/icon/no-image.png';
            }
            $url2 = url('/') . '/' . $city->slug . '-real-estate'; 
            echo '<a href="' . $url2 . '"><li class="list-inline-item"><div class="city_brd"><img src="' . $url . '" style="width: 80%;"/>' . $city->districts . '</div></li></a>';
        }
    }
    public function mbgetCity(Request $request)
    {
        $key = $request->key;
        $city_data = City::where('districts', 'like', '%' . $key . '%')->get();
        foreach ($city_data as $city) {
            if ($city->icon) {
                $url = url('/') . '/uploads/icon/' . $city->icon;
            } else {
                $url = url('/') . '/uploads/icon/no-image.png';
            }
            $url2 = url('/') . '/' . $city->slug . '-real-estate';
            echo '<a href="' . $url2 . '"><li class="mm-listitem" style="margin-right: 5px;"><span class="city_brd text-center"><img src="' . $url . '" style="width: 55%;"/><br>' . $city->districts . '</span></li></a>';
        }
    }
    public function getFrontCity(Request $request)
    {
        $key = $request->key;
        $city_data = City::where('districts', 'like', '%' . $key . '%')->get();
        echo '<ul class="front_nav">';
        foreach ($city_data as $city) {

            echo '<li class="front_li" onclick="setCity(&quot;' . $city->districts . '&quot;)">' . $city->districts . '</li>';
        }
        echo '</ul>';
    }

    public function getFrontCityData(Request $request)
    {
        $key = $request->key;
        $city_data = City::where('districts', 'like', '%' . $key . '%')->get();
        $data = array();
        foreach ($city_data as $city) {
            $data[] = $city->districts;
        }
        return $data;
    }

    public function getProjectFromCity(Request $request)
    {
        $state_id = $request->state_id;
        $city_id = $request->city_id;
        $locality = $request->locality;
        $project_title = $request->project_title;

        $titles = Property::where('state_id', $state_id)
            ->where('city_id', $city_id)
            ->where('locality', 'like', '%' . $locality . '%')
            ->where('title', 'like', '%' . $project_title . '%')
            ->pluck('title', 'id');
        return $titles;
    }


    public function getPropertyData(Request $request)
    {
        $property_id = $request->property_id;
        $property = Property::find($property_id);

        $category_ids = explode(',', $property->category_id);
        $category_data = Category::select('property_type')->whereIn('id', $category_ids)->first();
        if ($category_data->property_type == 'RESIDENTIAL') {
            $property->category_type =  'RESIDENTIAL';
        }

        if ($category_data->property_type == 'COMMERCIAL') {
            $property->category_type =  'RESIDENTIAL';
        }

        return json_encode($property);
    }

    public function getUser(Request $request)
    {
        $key = $request->key;
        $user_data = User::where('name', 'like', '%' . $key . '%')->get();
        echo '<ul id="nav" class="ul_list">';
        $i = 1;
        foreach ($user_data as $user) {

            echo '<li class="list"><div class="user_brd" id="user' . $i . '" onclick="getUser(' . $i . ');" data-id="' . $user->id . '"><br>' . $user->name . '(' . $user->email . ')</div></li></a>';
        }
        $i++;
        echo '</ul>';
    }

    public function getLocalityFromCity(Request $request)
    {
        $city_data = City::where('districts', $request->key)->first();
        if ($city_data) {
            return $response = Property::where('city_id', $city_data->district_id)->whereNotNull('locality')->groupBy('locality')->pluck('locality');
        }
    }


    public function getCategoryFromType(Request $request)
    {
        $category_data = Category::select('id', 'name')->where('property_type', $request->key)->get();
        if ($category_data) {
            return $category_data;
        }
    }

    public function getHomeLocation(Request $request)
    {
        $locations = [];
        if (isset($request->locality)) {
        $locations = Property::select('properties.title as location', 'properties.map_lat as latitude', 'properties.map_lng as longitude', 'districts.districts as city',  'states.state', 'users.name', 'properties.bhk_id', 'properties.category_id', 'properties.property_type', 'properties.slug', 'properties.id as property_id', 'properties.def_price')
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->join('states', 'states.state_id', '=', 'properties.state_id')
            ->join('users', 'users.id', '=', 'properties.user_id');

      
            $locality = $request->locality;
            $locations = $locations->where('properties.locality', 'LIKE', '%' . $locality . '%');

        if (isset($request->city)) {
            $city = $request->city;
            $district_id = City::where('districts', $city)->first()->district_id;
            $locations = $locations->where('properties.city_id', $district_id);
        }
        $locations =  $locations->get();
        $category_arr = [];
        $category_data = Category::select('id', 'name', 'property_type')->get();
        foreach ($category_data as $single_category) {
            $temp_arr = [];
            $temp_arr['id'] =  $single_category['id'];
            $temp_arr['name'] =  $single_category['name'];
            $temp_arr['category_type'] =  $single_category['property_type'];
            $category_arr[] = $temp_arr;
        }


        $locations = $locations->map(function ($item, $key) use ($category_arr) {
            $temp_category_id = $item->category_id;
            $temp_category_id_arr = explode(',', $temp_category_id);
            if (count($temp_category_id_arr) > 1) {
                $choosen_category_arr = [];
                $choosen_category_type_arr = [];
                foreach ($temp_category_id_arr as $choosen_category) {
                    foreach ($category_arr as $single_category) {
                        if ($single_category['id'] == $choosen_category) {
                            $choosen_category_arr[] =  $single_category['name'];
                            $choosen_category_type_arr[] =  $single_category['category_type'];
                        }
                    }
                }
                $category_name = implode(',', $choosen_category_arr);
                $category_type = implode(',', $choosen_category_type_arr);
            } else {
                foreach ($category_arr as $single_category) {
                    if ($single_category['id'] == $temp_category_id) {
                        $category_name =  $single_category['name'];
                        $category_type = $single_category['category_type'];
                    }
                }
            }
            return [$item->location, $item->latitude, $item->longitude, $item->city, $item->state, $item->name, $item->bhk_id, $item->property_id, $item->slug, $item->def_price, $item->property_type, $category_name, $category_type];
        });
        }
        return ($locations);
    }

    public function getFilterLocation(Request $request)
    {
        $city = $request->city;
        $locations = Property::select('properties.title as location', 'properties.map_lat as latitude', 'properties.map_lng as longitude', 'districts.districts as city',  'states.state', 'users.name', 'properties.bhk_id', 'properties.category_id', 'properties.property_type', 'properties.slug', 'properties.id as property_id', 'properties.def_price')
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->join('states', 'states.state_id', '=', 'properties.state_id')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->where('properties.address', 'LIKE', '%' . $address . '%')->get();
        $category_arr = [];
        $category_data = Category::select('id', 'name', 'property_type')->get();
        foreach ($category_data as $single_category) {
            $temp_arr = [];
            $temp_arr['id'] =  $single_category['id'];
            $temp_arr['name'] =  $single_category['name'];
            $temp_arr['category_type'] =  $single_category['property_type'];
            $category_arr[] = $temp_arr;
        }


        $locations = $locations->map(function ($item, $key) use ($category_arr) {
            $temp_category_id = $item->category_id;
            $temp_category_id_arr = explode(',', $temp_category_id);
            if (count($temp_category_id_arr) > 1) {
                $choosen_category_arr = [];
                $choosen_category_type_arr = [];
                foreach ($temp_category_id_arr as $choosen_category) {
                    foreach ($category_arr as $single_category) {
                        if ($single_category['id'] == $choosen_category) {
                            $choosen_category_arr[] =  $single_category['name'];
                            $choosen_category_type_arr[] =  $single_category['category_type'];
                        }
                    }
                }
                $category_name = implode(',', $choosen_category_arr);
                $category_type = implode(',', $choosen_category_type_arr);
            } else {
                foreach ($category_arr as $single_category) {
                    if ($single_category['id'] == $temp_category_id) {
                        $category_name =  $single_category['name'];
                        $category_type = $single_category['category_type'];
                    }
                }
            }
            return [$item->location, $item->latitude, $item->longitude, $item->city, $item->state, $item->name, $item->bhk_id, $item->property_id, $item->slug, $item->def_price, $item->property_type, $category_name, $category_type];
        });
        return ($locations);
    }

    public function markFavourite(Request $request)
    {
        $data = array();
        if (Auth::user()) {
            $user_id = Auth::user()->id;
            $property_id = $request->property_id;
            $count = FavouriteProperty::where('user_id', $user_id)->where('property_id', $property_id)->count();
            if ($count == 0) {
                $favourite_property = new FavouriteProperty();
                $favourite_property->user_id = $user_id;
                $favourite_property->property_id = $property_id;
                $favourite_property->save();
                $data['ACTION'] = 'MARKED';
                $data['COUNT'] = FavouriteProperty::where('user_id', $user_id)->count();
            } else {
                FavouriteProperty::where('user_id', $user_id)->where('property_id', $property_id)->delete();
                $data['ACTION'] = 'UNMARKED';
                $data['COUNT'] = FavouriteProperty::where('user_id', $user_id)->count();
            }
        } else {
            $data['ACTION'] = 'NOT_LOGIN';
        }
        return $data;
    }

    public function sendLoginOtp(Request $request)
    {
        $property_id = $request->property_id;
        $mobile = $request->mobile;
        $otp = rand(1111, 9999);
        $response = array();
        if (Auth::user())
        {
            $response['action'] = 'ALREADY_LOGGEDIN';
        }
        else
        {
            $user = User::where('phone', $mobile)->count();
            if ($user == 1)
            {
                Session::put('loginOTP', Helper::simple_crypt($otp));
                Session::put('loginMobile', $mobile);
                Helper::send_sms($mobile, $otp, 'signup');
                $response['action'] = 'OTP_SENT';
            }
            else
            {
                $response['action'] = 'MOBILE_NOT_EXIST';
            }
        }
        return $response;
    }

    public function resendLoginOtp(Request $request)
    {
        $mobile = Session::get('loginMobile');
        $otp = rand(1111, 9999);
        $response = array();
        if (Auth::user())
        {
            $response['action'] = 'ALREADY_LOGGEDIN';
        }
        else
        { 
            $user = User::where('phone', $mobile)->count();
            if ($user == 1)
            {
                Helper::send_sms($mobile, $otp, 'signup');
                Session::put('loginOTP', Helper::simple_crypt($otp));
                Session::put('loginMobile', $mobile);
                $response['action'] = 'OTP_RESENT';
            }
            else
            {
                $response['action'] = 'MOBILE_NOT_EXIST';
            }
        }
        return $response;
    }


    public function sendRegisterOtp(Request $request)
    {
        $phone = $request->phone;
        $response = array();
        if (Auth::user())
        {
            $response['action'] = 'ALREADY_LOGGEDIN';
            $response['message'] = 'Already Logged In';
        }
        else
        {
            $user = User::where('phone', $phone)->count();
            if ($user > 0)
            {
                $response['action'] = 'MOBILE_EXIST';
                $response['message'] = 'Mobile Number Exist';
            }
            else
            {
                $otp = rand(1111, 9999);
                Helper::send_sms($phone, $otp, 'signup');
                $otp = Helper::simple_crypt($otp);
                Session::put('registerMobile', $phone);
                Session::put('registerOTP', $otp);
                $response['action'] = 'OTP_SENT';
            }
        }
        return $response;
    }

   
    public function resendRegisterOtp(Request $request)
    {
        $mobile = $request->mobile;
        $otp = rand(1111, 9999);
        $response = array();
        Helper::send_sms($mobile, $otp, 'signup');
        $otp = Helper::simple_crypt($otp);
        Session::put('registerMobile', $mobile);
        Session::put('registerOTP', $otp);
        $response['action'] = 'OTP_RESENT';
        return $response;
    }
    
    public function verifyLoginOtp(Request $request)
    {
        $otp = $request->otp;
        $session_otp = Session::get('loginOTP');
        $mobile =  Session::get('loginMobile');
        $response = array();
        if (Helper::simple_crypt($otp)  == $session_otp)
        {
            $user = User::where('phone', $mobile)->first();
            if ($user)
            {
                if(Auth::loginUsingId($user->id))
                {
                    $roleModulePermission = RoleModulePermission::where('role_id', $user->role_id)->pluck('module_permission_name');
                    Session::put('permissions', $roleModulePermission);
                    Session::put('user', $user);
                    $response['action'] = 'OTP_MATCHED';
                    $response['message'] = 'Login Success.';
                    Session::put('loginMobile', '');
                    Session::put('loginOTP', '');
                }
                else
                {
                    $response['action'] = 'NOT_MATCHED';
                    $response['message'] = 'Invalid OTP';
                }
            }
            else
            {
                $response['action'] = 'NOT_MATCHED';
                $response['message'] = 'Invalid OTP';
            }
        }
        else
        {
            $response['action'] = 'NOT_MATCHED';
            $response['message'] = 'Invalid OTP';
        }
        return $response;
    }


    // OTP verify Register page
    public function verifyRegisterOtp(Request $request)
    {
        $otp = $request->otp;
        $session_otp = Session::get('registerOTP');

        if (Helper::simple_crypt($otp) == $session_otp) {

            $response = array();
            $response['action'] = 'OTP_MATCHED';
            $response['message'] = 'Register Success.';
            Session::put('registerOTP', 'OTP_MATCHED');
            return $response;
        } else {

            $response = array();
            $response['action'] = 'NOT_MATCHED';
            $response['message'] = 'Invalid OTP, Please enter correct OTP.';
            return $response;
        }
    }

    // OTP verify Register page

    public function applyPromoCode(Request $request)
    {
        $promoCode = $request->input('promo_code');
        $amount = $request->input('amount');

        // Check if the promo code exists
        $promo = PromoCode::where('code', $promoCode)->first();

        if ($promo) {
            // where('max_uses', '<', 'used_count')
            // if(empty($promo->max_uses) && $promo->max_uses>0 && !empty($promo->used_count) &&  ($promo->used_count <  $promo->max_uses))
            // {
               
            // }
            // else
            // {
            //     return response()->json(['error' => 'Promo code has been reached maximum usage limit.'], 404);
            // }
            $discount = $promo->type === 'flat' ? $promo->amount : ($amount / 100) * $promo->amount;

            if(isset($promo->max_discount) && $promo->max_discount>0 && $promo->type === 'percentage')
            {
                $discount = min($discount, $promo->max_discount);
            }
            return response()->json(['discount' => $discount]);            
        } else {
            // Promo code not found, return error
            return response()->json(['error' => 'Promo code not found'], 404);
        }
    }

    private function updateRazorpayOrder(Order $order)
    {
        // Call Razorpay API to update order
        $razorpayOrderId = $order->id;
        $newAmount = $order->amount * 100; // Convert amount to paise
        $razorpay = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $razorpayOrder = $razorpay->orders->fetch($razorpayOrderId);
        $razorpayOrder->amount = $newAmount;
        $razorpayOrder->save();
        return $razorpayOrder;
    }
}
