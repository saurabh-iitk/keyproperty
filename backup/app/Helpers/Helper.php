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
        $ip_address = "49.36.215.26"; //$_SERVER['REMOTE_ADDR'];
        $geopluginURL = 'http://www.geoplugin.net/php.gp?ip=' . $ip_address;
        $addrDetailsArr = unserialize(file_get_contents($geopluginURL));
        $city_data = $addrDetailsArr['geoplugin_city'];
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
        $city_data_allow = City::where("is_allowed", "ALLOWED")->get();
        return $city_data_allow;
    }
    public static function getNotAllowedCity()
    {
        $city_data_not = City::where("is_allowed", "NOT_ALLOWED")->get();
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

        $property = Property::where('category_id', $id)->get();
        return count($property);

    }
    public static function getCountCatePropertyonCity($id, $city_id)
    {

        $property = Property::where('category_id', $id)->where('properties.city_id', $city_id)->get();
        return count($property);

    }
    public static function getCountStateProperty($id)
    {

        $property = Property::where('state_id', $id)->get();
        return count($property);

    }
    public static function getAllowProperty()
    {
        $id = Auth::user()->id;
        $propertyData = Property::where('user_id', $id)->get();
        $countProperty = count($propertyData);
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
        $userData = User::where('parent_id', $id)->get();
        $countUser = count($userData);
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
        $headers=get_headers($url);
        return stripos($headers[0],"200 OK")?true:false;
    }
}
