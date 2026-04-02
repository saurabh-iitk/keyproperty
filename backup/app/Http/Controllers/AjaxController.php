<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\User;


class AjaxController extends Controller
{
    public function get_city_status(Request $request) {
        $id = $request->id;
        $data=City::where('district_id',$id)->first();
        $status=$data->status;
        if($status==1){
            City::where('district_id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            City::where('district_id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
   public function get_user_block(Request $request) {
        $id = $request->id;
        $data=User::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            User::where('id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            User::where('id',$id)->update(['status'=>1]);
            return $status=1;
        }
     
   }
    public function fetchCity(Request $request){
    $state_id=$request->state_id;
    $city_data=City::where('state_id',$state_id)->get();
    echo '<select name="city_id" id="city_id" class="form-control" required="true">';
    echo '<option value="">-- Please Choose City --</option>';
    foreach($city_data as $city){
        echo '<option value="'.$city->district_id.'">'.$city->districts.'</option>';
    }
    echo '</select>';
   }
   public function getCity(Request $request){
    $key=$request->key;
    $city_data=City::where('districts','like','%'.$key.'%')->get();
    foreach($city_data as $city){
            if($city->icon){
                $url=url('/').'/uploads/icon/'.$city->icon; 
            }else{
                $url=url('/').'/uploads/icon/no-image.png';
            }
            $url2=url('/').'/'.$city->slug.'-real-estate';
             echo '<a href="'.$url2.'"><li class="list-inline-item" style="margin-right:11px;"><div class="city_brd"><img src="'.$url.'" style="width: 55%;"/><br>'.$city->districts.'</div></li></a>';
        }
    }
    public function mbgetCity(Request $request){
    $key=$request->key;
    $city_data=City::where('districts','like','%'.$key.'%')->get();
        foreach($city_data as $city){
            if($city->icon){
                $url=url('/').'/uploads/icon/'.$city->icon; 
            }else{
                $url=url('/').'/uploads/icon/no-image.png';
            }
             $url2=url('/').'/'.$city->slug.'-real-estate';
             echo '<a href="'.$url2.'"><li class="mm-listitem" style="margin-right: 5px;"><span class="city_brd text-center"><img src="'.$url.'" style="width: 55%;"/><br>'.$city->districts.'</span></li></a>';
        }
    }
    public function getFrontCity(Request $request){
    $key=$request->key;
    $city_data=City::where('districts','like','%'.$key.'%')->get();
    echo '<ul class="front_nav">';
    foreach($city_data as $city){
            
             echo '<li class="front_li" onclick="setCity(&quot;'.$city->districts.'&quot;)">'.$city->districts.'</li>';
        }
        echo '</ul>';
    }
    public function getUser(Request $request){
    $key=$request->key;
    $user_data=User::where('name','like','%'.$key.'%')->get();
     echo '<ul id="nav" class="ul_list">';
     $i=1;
    foreach($user_data as $user){
           
            echo '<li class="list"><div class="user_brd" id="user'.$i.'" onclick="getUser('.$i.');" data-id="'.$user->id.'"><br>'.$user->name.'('.$user->email.')</div></li></a>';
            
        }
        $i++;
        echo '</ul>';
    }

}
