<?php
namespace App\Helpers;

use App\Models\Amenities;
use App\Models\Category;
use App\Models\City;
use App\Models\Furnishing;
use App\Models\Map;
use App\Models\Media;
use App\Models\Package;
use App\Models\Price;
use App\Models\Property;
use App\Models\State;
use App\Models\User;
use App\Models\Role;
use App\Models\FavouriteProperty;
use App\Models\BookmarkLink;
use App\Models\BookmarkCategory;
use Auth;
use File;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Helper
{
    public static function fetch_media($id)
    {
        $media = Media::where('user_id', $id)->paginate(16);
        return $media;
    }
    public static function fetch_photo($id)
    {
        if (!empty($id)) {
            $photo = Media::where('id', $id)->first();
            if (!empty($photo)) {
                return $photo->file_name;
            } else {
                return "no-image.png";
            }

        } else {
            return "no-image.png";
        }

    }
    public static function fetch_category($id)
    {
        $category = Category::where('id', $id)->first();
        return $category;
    }

    public static function numberToWord($number)
    {
        $no = (int) floor($number);
        $point = (int) round(($number - $no) * 100);
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array('0' => '', '1' => 'one', '2' => 'two',
            '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
            '7' => 'seven', '8' => 'eight', '9' => 'nine',
            '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
            '13' => 'thirteen', '14' => 'fourteen',
            '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
            '18' => 'eighteen', '19' => 'nineteen', '20' => 'twenty',
            '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
            '60' => 'sixty', '70' => 'seventy',
            '80' => 'eighty', '90' => 'ninety');
        $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;

            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] .
                " " . $digits[$counter] . $plural . " " . $hundred
                :
                $words[floor($number / 10) * 10]
                    . " " . $words[$number % 10] . " "
                    . $digits[$counter] . $plural . " " . $hundred;
            } else {
                $str[] = null;
            }

        }
        $str = array_reverse($str);
        $result = implode('', $str);

        if ($point > 20) {
            $points = ($point) ?
            "" . $words[floor($point / 10) * 10] . " " .
            $words[$point = $point % 10] : '';
        } else {
            $points = $words[$point];
        }
        if ($points != '') {
            echo $result . "Rupees  " . $points . " Paise Only";
        } else {

            echo strtoupper($result) . "Rupees Only";
        }

    }
    public static function fetchStateSlug($name)
    {
        $state = State::where('state', 'like', '%' . $name . '%')->first();
        return $state->slug;

    }
    public static function createSlug($value)
    {
        $slug = Str::slug($value, '-');
        return $slug;

    }
    public static function fetchbhkPrice($bid, $pid, $uid)
    {
        $data = Price::where('property_id', $pid)->where('bhk_id', $bid)->where('user_id', $uid)->first();
        return $data;
    }
    public static function getLocation()
    {
        // $ip_address = "146.70.142.84"; //$_SERVER['REMOTE_ADDR'];
        // // $ip_address = "49.36.215.26"; //$_SERVER['REMOTE_ADDR'];
        // $geopluginURL = 'http://www.geoplugin.net/php.gp?ip=' . $ip_address;
        // $addrDetailsArr = unserialize(file_get_contents($geopluginURL));
        // $city_data = $addrDetailsArr['geoplugin_city'];
        
        $city_data = 'Mumbai';
        return $city_data;
    }
    public static function fetchDeafultPrice($pid, $price_status)
    {

        $price_data = Price::select('amount')->where('property_id', $pid)->whereIn('price_status', $price_status)->first();

        if ($price_data->amount) {
            return $price = $price_data->amount;
        } else {
            return $price = '';
        }

    }
    public static function getAllowedCity()
    {
        $city_data_allow = City::where("is_allowed", "ALLOWED")->orderBy('districts') ->get();
        return $city_data_allow;
    }
    public static function getNotAllowedCity()
    {
        $city_data_not = City::where("is_allowed", "NOT_ALLOWED")->orderBy('districts') ->get();
        return $city_data_not;
    }
    public static function getMapKey()
    {
        $settings = Map::where('id', 1)->first();
        return $settings;
    }
    public static function getPriceShort($price)
    {

        if (($price >= 500) && ($price < 100000)) {
            return $pr = round($price);
        } elseif (($price >= 100000) && ($price < 10000000)) {
            return $pr = round(($price / 100000), 2) . " Lac";
        } else if (($price >= 10000000) && ($price < 1000000000)) {
            return $pr = round(($price / 10000000), 2) . " Cr";
        } else {
            return $pr = "N.A.";
        }
    }
    public static function fetchCategoryData($id)
    {
        $category = Category::where('id', $id)->first();
        return $category->name;

    }
    public static function fetchFurnishingData($id)
    {

        $furnishing = Furnishing::where('id', $id)->first();
        return $furnishing;

    }
    public static function fetchAmentiesData($id)
    {

        $amenities = Amenities::where('id', $id)->first();
        return $amenities;

    }
    public static function getCountCateProperty($id)
    {
        return Property::where('category_id', $id)->count();
    }
    public static function getCountCatePropertyonCity($id, $city_id)
    {
        return Property::where('category_id', $id)->where('properties.city_id', $city_id)->count();
    }
    public static function getCountStateProperty($id)
    {
        return Property::where('state_id', $id)->count();
    }
    public static function getAllowProperty()
    {
        $id = Auth::user()->id;
        $countProperty = Property::where('user_id', $id)->count();
        $userPost = User::where('id', $id)->where('is_allowed_posting', '>', $countProperty)->first();
        if ($userPost) {
            return 1;
        } else {
            return 0;
        }

    }
    public static function getAllowUser()
    {
        $id = Auth::user()->id;
        $countUser = User::where('parent_id', $id)->count();
        $userCount = User::where('id', $id)->where('is_allowed_user', '>', $countUser)->first();
        if ($userCount) {
            return 1;
        } else {
            return 0;
        }

    }
    public static function fetchState_id($value)
    {
        $state = State::where('state', 'like', '%' . $value . '%')->first();
        if (!empty($state)) {
            return $state->state_id;
        } else {
            return $state = null;
        }

    }
    public static function fetch_city_by_name($value)
    {
        $district = City::where('districts', 'like', '%' . $value . '%')->first();
        if (!empty($district)) {
            return $district->district_id;
        } else {
            return $district = null;
        }

    }
    public static function fetchCity_id($value)
    {
        $district = City::where('districts', 'like', '%' . $value . '%')->first();
        if (!empty($district)) {
            return $district->district_id;
        } else {
            return $district = null;
        }

    }
    public static function fetchCityName($value)
    {
        $city = City::where('district_id', $value)->first();
        if (!empty($city)) {
            return $city->districts;
        } else {
            return $city = null;
        }

    }
    public static function fetchCategory($value)
    {
        $category = Category::where('name', 'like', '%' . $value . '%')->first();
        if (!empty($category)) {
            return $category->id;
        } else {
            return $category = null;
        }

    }
    public static function possessionStatus($value)
    {
        if ($value == "New") {
            $possession = 1;
        } elseif ($value == "New Launch") {
            $possession = 2;
        } elseif ($value == "Early Stage Construction") {
            $possession = 3;
        } elseif ($value == "Near Possession") {
            $possession = 4;
        } elseif ($value == "Mid Stage Construction") {
            $possession = 5;
        } elseif ($value == "Ready to Move") {
            $possession = 6;
        } else {
            $possession = 0;
        }
        return $possession;
    }
    public static function getUserPackage($id)
    {
        $user = User::where('id', $id)->first();
        $pid = $user->pkg_id;
        $package = Package::where('id', $pid)->first();
        return $package;
    }

    public static function insertGallery($links)
    {
        if (!empty($links)) {
            $path_load = public_path('/uploads/media/');
            // $path_load=str_replace('files/public/', '', $path_load);

            $imgGallery = [];
            $images = array_filter(json_decode($links));
            $cnt = count($images);

            for ($i = 0; $i < $cnt; $i++) {

                if ($i == 6) {
                    break;
                }

                $info = pathinfo($images[$i]);

                if (Helper::check_image_available($images[$i])) {
                    $icon = rand(100, 999) . time() . '.' . $info['extension'];
                    $contents = Helper::download_image($images[$i], $path_load . $icon);
                    $insert = array(
                        'file_name' => $icon,
                        'file_path' => $path_load,
                        'user_id' => '1',
                    );
                    $insertData = Media::create($insert);
                    $id = $insertData->id;
                    array_push($imgGallery, $id);
                }

            }
            return $imgGallery;
        }
    }

    public static function insertGalleryWasabi($links)
    {
        if (!empty($links)) {
            $path_load = 'uploads/media/';
            $imgGallery = [];
            $images = array_filter(json_decode($links));
            $cnt = count($images);
            for ($i = 0; $i < $cnt; $i++) {
                if ($i == 6) {
                    break;
                }

                $images[$i] = html_entity_decode($images[$i]);

                $info = pathinfo($images[$i]);
                if (Helper::check_image_available($images[$i])) {
                    $icon = rand(100, 999) . time() . '.' . $info['extension'];

                    $contents = Helper::download_image_wasabi($images[$i], $path_load, $icon);

                    $path_load = str_replace('\\', '', $path_load);
                    $insert = array(
                        'file_name' => $icon,
                        'file_path' => env('AWS_ENDPOINT') . '/' . env('AWS_BUCKET') . '/' . $path_load,
                        'user_id' => '1',
                        'server' => 's3',
                    );
                    $insertData = Media::create($insert);
                    $id = $insertData->id;
                    array_push($imgGallery, $id);
                }
            }
            return $imgGallery;
        }
    }

    public static function insertAmeties($amen)
    {
        if (!empty($amen)) {
            $path_load = public_path('/uploads/icon/');
            $amen_data = [];
            $images = array_filter(json_decode($amen));
            foreach ($images as $img) {
                $amenValue = $img->amenity;
                $amenities = Amenities::where('name', $amenValue);
                if ($amenities->count() > 0) {
                    foreach ($amenities->get() as $amenity) {
                        $amen_data[] = $amenity->id;
                    }
                } else {
                    $info = pathinfo($img->icon);
                    if (Helper::check_image_available($img->icon)) {
                        $icon = rand(100, 999) . time() . '.' . $info['extension'];
                        $contents = Helper::download_image($img->icon, $path_load . $icon);
                        $insert = array('name' => $amenValue, 'icon' => $icon, 'user_id' => '1');
                        $insertData = Amenities::create($insert);
                        $amen_data[] = $insertData->id;
                    }
                }

            }
            return $amen_data;
        }
    }

    public static function getImagePath($media_id)
    {
        $data = Media::find($media_id);
        $file_name = $data->file_name;

        if ($data->server === 'local') {
            $APP_URL = env('APP_URL');
            return $END_URL = $APP_URL . '/uploads/media/' . $file_name;
        } elseif ($data->server === 's3') {
            $AWS_ENDPOINT = env('AWS_ENDPOINT');
            $AWS_BUCKET = env('AWS_BUCKET');
            return $END_URL = $AWS_ENDPOINT . '/' . $AWS_BUCKET . '/uploads/media/' . $file_name;
        } else {

        }
    }

    public static function download_image($url, $saveto)
    {
        $url = html_entity_decode($url);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_BINARYTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $raw = curl_exec($ch);
        curl_close($ch);
        if (file_exists($saveto)) {
            unlink($saveto);
        }
        $fp = fopen($saveto, 'x');
        fwrite($fp, $raw);
        fclose($fp);
    }

    public static function download_image_wasabi($url, $destination, $file_name)
    {
        if (!File::isDirectory(base_path() . '/public/uploads/' . $destination)) {
            File::makeDirectory(base_path() . '/public/uploads/' . $destination, 0777, true, true);
        }
        $url = html_entity_decode($url);
        $path = $destination . $file_name;
        return Storage::disk('s3')->put($path, file_get_contents($url));
    }

    public static function check_image_available($url)
    {
        $url = html_entity_decode($url);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $is_image_available = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($is_image_available == 404) {
            return false;
        } else {
            return true;
        }
    }
    public static function createPageLinks($id)
    {

        $user = User::where('id', $id)->first();
        $profile = Package::select('profile_page_allowed')->where('id', $user->pkg_id)->first();
        if ($profile != null) {
            return $links = Crypt::encrypt($id);
        }

    }

    public static function cdn_path($path)
    {
     //$public_path = env('PUBLIC_PATH');
     //$cdn_url = env('AWS_URL');
     
     $cdn_url='https://d1fz7suvacs8t.cloudfront.net';
      if ($cdn_url && !empty($path)) {
          $path = ltrim($path, '/');
          return rtrim($cdn_url, '/') . '/' . $path;
      }
      return $path;
    }
    
    public static  function url_exists($url)
    {
        return true;
    }
    
     public static function fetch_role($id)
    {
        return Role::where('id', $id)->first();
    }
    
    
    public static function getPropertyCode()
    {
        return $property = Property::count()+1;
    }
    
    public static function getSiteContact($type)
    {
        if($type == 'email')
        {
            return 'leads@keyproperty.in';
        }
        elseif($type == 'mobile')
        {
            return '919111590731';
        }
        elseif($type == 'whatsapp')
        {
            return '919111590731';
        }
    }

    public static function simple_crypt($string, $action = 'e')
    {
        // you may change these values to your own
        $secret_key = 'keyproperty@indore';
        $secret_iv = 'ZXCVBNMLKJHGFDSAQWERTYUIOP';

        $output = false;
        $encrypt_method = 'AES-256-CBC';
        $key = hash('sha256', $secret_key);
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'e') {
            $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
        } elseif ($action == 'd') {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }
        return $output;
    }

    public static function is_marked_favourite($property_id)
    {
        if(Auth::user())
        {
            $user_id =  Auth::user()->id;;
            $count = FavouriteProperty::where('property_id', $property_id)->where('user_id', $user_id)->count();
            if($count == 1)
            {
                return 'active';
            }
            else
            {
                return '';
            }
        }
        else
        {
            return '';
        }
    }

    public static function send_sms($mobile, $otp, $type)
    {
        $mobile = str_replace('+', '', $mobile);
        $mobile = str_replace('-', '', $mobile);
        $mobile = str_replace(' ', '', $mobile);
        if(strlen($mobile)==12)
        {
            $mobile = substr($mobile, 2);
        }

        $api_key = '';
        $contacts = $mobile;
        $from = 'KEYPRT';
        $pe_id = '1701170996945410913';
        $api_key = '265F004017CBDA';
        if($type == 'signup')
        {
            $template_id = '1707171014868241255';
            $sms_text = 'Your Signup OTP is: '.$otp.' Team KeyProperty';
        }

        if($type == 'login')
        {
            $template_id = '1707171014871373102';
            $sms_text = 'Your Login OTP is: '.$otp.' Team KeyProperty';
        }

        if($type == 'forgot_password')
        {
            $template_id = '1707171014877816502';
            $sms_text = 'Your Forgot Password OTP is: '.$otp.' Team KeyProperty';
        }

        if($type == 'ask_price')
        {
            $template_id = '1707171014884025313';
            $sms_text = 'Your Ask Price OTP is: '.$otp.' Team KeyProperty';
        }
    
        $sms_text = urlencode($sms_text);
        $api_url = "http://whysms.in/app/smsapi/index.php?key=".$api_key."&campaign=11272&routeid=16&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text."&template_id=".$template_id."&pe_id=".$pe_id;
         return file_get_contents($api_url);
    }
    public static function get_fav_count($user_id)
    {
        return FavouriteProperty::where('user_id', $user_id)->count();
    }

    public static function fetch_citywise_bookmark($city, $bookmark_category_id)
    {
        $city_id =  Helper::fetch_city_by_name($city);
        $bookmarks = BookmarkLink::where('bookmark_category_id', $bookmark_category_id)->where('city_id', $city_id)->get();
        return $bookmarks;
    }

    public static function fetch_bookmark_category()
    {
        $BookmarkCategory = BookmarkCategory::where('status', 1)->get();
        return $BookmarkCategory;
    }
    
      public static function formatNumber($number) {
       // Define the units and their corresponding names
        $units = array(
            10000000 => 'Crore',
            100000 => 'Lacs',
        );

        // Iterate through the units and their names
        foreach ($units as $unit => $name) {
            // Check if the number is greater than or equal to the current unit
            if ($number >= $unit) {
                // Calculate the quotient
                $quotient = floor($number / $unit);
                // Format the output string
                $formattedNumber = $quotient . ' ' . $name;
                return $formattedNumber;
            }
        }
        // If the number is less than 100, return it as is
        return $number;
    }

     public static function getPropertyTitle($property, $type)
    {
        if($type=='Buy')
        {
            $type = 'sell';
        }

        if($type=='Rent')
        {
            $type = 'rent';
        }
        $category_data = Category::where('id', $property->category_id)->first();
        $category_name = $category_data->name;
        $category_type = strtolower($category_data->property_type);
        $project_size = $property->project_size;
        $project_size = str_replace("-", ", ", $project_size);

        $tite_array = [];
        if($category_name == 'Plot' || $category_name  == 'Land')
        {
            if($property->area)
            {
                $project_size =  $property->area. " ".$property->area_unit;
            }
            elseif($property->area)
            {
                $project_size =  $property->square . " sqft";
            }
            else
            {

            }
            $tite_array[]= $project_size;
        }
        else
        {
            $tite_array[]= $project_size;
            $tite_array[]= ucwords($category_type);
        }
        
        $tite_array[]= $category_name;
        $tite_array[]= "for";
        $tite_array[]= $type;
        $tite_array[]= "in";
        $tite_array[]= $property->title;
        $tite_array[]= "by";
        $tite_array[]= ucwords(trim($property->name));
        $tite_array[]= ucwords(trim($property->address));
        $tite_array[]=  Helper::fetchCityName($property->city_id);
        if($property->def_price>1)
        {
            $tite_array[]= "under";
            $tite_array[]=  Helper::formatNumber($property->def_price);
        }

        return implode(" ", $tite_array);
    }
}