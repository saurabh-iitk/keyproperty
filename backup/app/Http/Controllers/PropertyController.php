<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\BHK;
use App\Models\User;
use App\Models\Amenities;
use App\Models\Furnishing;
use App\Models\Category;
use App\Models\State;
use App\Models\City;
use App\Models\Property;
use App\Models\PropertySEO;
use App\Models\Project;
use App\Models\Price;
use Helper;
use Auth;
use Alert;

class PropertyController extends Controller
{
    public function index(){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Property View";
        $property_data=Property::select('properties.*','districts.*','users.id as uid','users.name')->join('districts','districts.district_id','=','properties.city_id')->join('users','users.id','=','properties.user_id')->where('user_id',$id)->get();
        return view('admin.property.index',compact('title','property_data'));
    }
    public function create()
    {
      $countPost=Helper::getAllowProperty();
        if($countPost==0){
             return redirect()->route('property.index')->with('fail', 'You reached maximum posting level,Please upgrade your Plan'); 
        }

        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add Property";
        $category_data=Category::get();
        $amenities_data=Amenities::get();
        $furnishing_data=Furnishing::get();
        $bhk_data=BHK::get();
        $state_data=State::get();
        $project_data=Project::where('user_id',$id)->get();
        return view('admin.property.add',compact('title','category_data','amenities_data','furnishing_data','bhk_data','state_data','project_data'));
    }
    public function store(Request $request){
     
          $validator = Validator::make($request->all(), [
                'content' => 'required',
                'state_id' => 'required',
                ],
                [
                    'content.required' => 'Please Enter some text or content for your property',
                    'state_id.required' => 'Please choose property state',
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
                    
                }
        $id=Auth::user()->id;
       $bhk=$request->bhk;
       if(empty($bhk)){
            return back()->with('fail', 'Please choose at least one checkbox for BHK Price,default price and price value '); 
       }
        $def=$request->default;
        $cnt=count($bhk);
        $title=$request->title;
        $slug=Str::slug($title, '-');
        $gal=$request->gallery;

        $cat=$request->category_id;
        $fur=$request->furnishing;
        $amen=$request->amenties;
        if(!empty(array_filter($request->gallery))){
            
            $gallery=json_encode($request->gallery);
        
        }else{
            $gallery=Null; 
        }
        if(empty($cat)){
            $category=Null;
             return back()->with('fail', 'Please choose at least one category'); 
        }else{
            $category=json_encode($request->category_id);
        }
        if(empty($fur)){
            $furnishing=Null;
        }else{
            $furnishing=json_encode($request->furnishing);
        }
        if(empty($amen)){
            $amenties=Null;
        }else{
            $amenties=json_encode($request->amenties);
        }
        $data_array=array(
            'project_id'=>$request->project_id,
            'bhk_id'=>json_encode($bhk),
            'title'=>$request->title,
            'code'=>$request->code,
            'slug'=>$slug,
            'content'=>$request->content,
            'short_content'=>$request->short_content,
            'youtube_link'=>$request->youtube_link,
            'brochure_link'=>$request->brochure_link,
            'feature_img'=>$request->feature_img,
            'video_file'=>$request->video_file,
            'floor_plan'=>$request->floor_plan,
            'gallery'=>$gallery,
            'no_bed'=>$request->no_bed,
            'no_bathroom'=>$request->no_bathroom,
            'square'=>$request->square,
            'no_garage'=>$request->no_garage,
            'year_built'=>$request->year_built,
            'area'=>$request->area,
            'state_id'=>$request->state_id,
            'city_id'=>$request->city_id,
            'pincode'=>$request->pincode,
            'address'=>$request->address,
            'map_lat'=>$request->map_lat,
            'map_lng'=>$request->map_lng,
            'category_id'=>$category,
            'property_type'=>$request->property_type,
            'furnishing'=>$furnishing,
            'is_sold'=>$request->is_sold,
            'amenties'=>$amenties,
            'user_id'=>$id,
        );
        $dataCheck=Property::where('title',$title)->where('code',$request->code)->where('city_id',$request->city_id)->first();
        if($dataCheck){
            return back()->with('fail', 'Duplicate Property Title or Code found for same city'); 
        }
        $property=Property::create($data_array);
        $property_id=$property->id;
        
        if($cnt > 0){
            for($i=0;$i<=$cnt-1;$i++){
                $bhk_id=$bhk[$i];
                $price_id=$request->input("price".$bhk_id);
                $dataprice = array(
                    'property_id'=>$property_id,
                    'amount'=>$price_id,
                    'bhk_id'=>$bhk_id,
                    'user_id'=>$id,
                    'price_status'=>$def,
                );  
                $insert=Price::create($dataprice);
            }
            $price_data=Helper::fetchbhkPrice($def,$property_id,$id);
            $price=$price_data->amount;
            $property=Property::where('id',$property_id)->update(["def_price"=>$price]);

        }
        $dataseo = array(
            'property_id'=>$property_id,
            'seo_index'=>$request->seo_index,
            'seo_tag'=>$request->seo_tag,
            'seo_meta'=>$request->seo_meta,
            'seo_desc'=>$request->seo_desc,
            'seo_image'=>$request->seo_file,
            'facebook_title'=>$request->facebook_title,
            'facebook_desc'=>$request->facebook_desc,
            'twitter_title'=>$request->twitter_title,
            'twitter_desc'=>$request->twitter_desc,
        );

        $insert=PropertySEO::create($dataseo);
        if($insert){
            return back()->with('pass', 'Property inserted Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in insertion of Property'); 
        }  
    }
   public function status(Request $request) {
        $id = $request->id;
        $data=Property::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            Property::where('id',$id)->update(['status'=>0]);
            return $status=0;
        }else{
            Property::where('id',$id)->update(['status'=>1]);
            return $status=1;
        }  
   }
   public function edit(Request $request,$property_id){

        if (in_array('property_update', Session::get('permissions')->toArray())){
        $user_id=Auth::user()->id;

        $title="Super Admin : Edit Property";
        $category_data=Category::get();
        $amenities_data=Amenities::get();
        $furnishing_data=Furnishing::get();
        $bhk_data=BHK::get();
        $state_data=State::get();
        $project_data=Project::where('user_id',$user_id)->get();
        $property_data=Property::join('districts','districts.district_id','=','properties.city_id')->where('properties.id',$property_id)->first();
        return view('admin.property.edit',compact('title','category_data','amenities_data','furnishing_data','bhk_data','state_data','project_data','property_data'));
        }else{
             return redirect()->route('dashboard')->with('fail', 'You are not authorized to use this Action');
        }
    }
    public function update(Request $request,$id){
        
        $user_id=Auth::user()->id;
        $state_id=$request->state_id;
        $bhk=$request->bhk;
        if(empty($bhk)){
            return back()->with('fail', 'Please choose at least one checkbox for BHK Price,default price and price value '); 
       }
        $def=$request->default;
        $cnt=count($bhk);
        $title=$request->title;
        $slug=Str::slug($title, '-');

        $gal=$request->gallery;
        $cat=$request->category_id;
        $fur=$request->furnishing;
        $amen=$request->amenties;
        if(!empty(array_filter($request->gallery))){
            
            $gallery=json_encode($request->gallery);
        
        }else{
            $gallery=Null; 
        }
        if(empty($cat)){
            $category=Null;
             return back()->with('fail', 'Please choose at least one category'); 
        }else{
            $category=json_encode($request->category_id);
        }
        if(empty($fur)){
            $furnishing=Null;
        }else{
            $furnishing=json_encode($request->furnishing);
        }
        if(empty($amen)){
            $amenties=Null;
        }else{
            $amenties=json_encode($request->amenties);
        }

        $data_array=array(
    
            'bhk_id'=>json_encode($bhk),
            'title'=>$request->title,
            'code'=>$request->code,
            'slug'=>$slug,
            'short_content'=>$request->short_content,
            'content'=>$request->content,
            'youtube_link'=>$request->youtube_link,
            'brochure_link'=>$request->brochure_link,
            'feature_img'=>$request->feature_img,
            'video_file'=>$request->video_file,
            'floor_plan'=>$request->floor_plan,
            'gallery'=>$gallery,
            'no_bed'=>$request->no_bed,
            'no_bathroom'=>$request->no_bathroom,
            'square'=>$request->square,
            'no_garage'=>$request->no_garage,
            'year_built'=>$request->year_built,
            'area'=>$request->area,
            'state_id'=>$state_id,
            'city_id'=>$request->city_id,
            'pincode'=>$request->pincode,
            'address'=>$request->address,
            'map_lat'=>$request->map_lat,
            'map_lng'=>$request->map_lng,
            'category_id'=>$category,
            'property_type'=>$request->property_type,
            'furnishing'=>$furnishing,
            'is_sold'=>$request->is_sold,
            'assurity'=>$request->assurity,
            'possession'=>$request->possession,
            'amenties'=>$amenties,
            'user_id'=>$user_id,


        );

        $property=Property::where('id',$id)->update($data_array);
        
        if($cnt > 0){
            for($i=0;$i<=$cnt-1;$i++){
                $bhk_id=$bhk[$i];
                $price_id=$request->input("price".$bhk_id);
                $dataprice = array(
                    'amount'=>$price_id,
                    'bhk_id'=>$bhk_id,
                    'price_status'=>$def,
                );  
                $update=Price::where('property_id',$id)->where('bhk_id',$bhk_id)->update($dataprice);
            }
        }
        $dataseo = array(
            'seo_index'=>$request->seo_index,
            'seo_tag'=>$request->seo_tag,
            'seo_meta'=>$request->seo_meta,
            'seo_desc'=>$request->seo_desc,
            'seo_image'=>$request->seo_file,
            'facebook_title'=>$request->facebook_title,
            'facebook_desc'=>$request->facebook_desc,
            'twitter_title'=>$request->twitter_title,
            'twitter_desc'=>$request->twitter_desc,
        );
     
        $update=PropertySEO::where('property_id',$id)->update($dataseo);
        if($update){
            return back()->with('pass', 'Property update Successfully...!'); 
        }else{

            return back()->with('fail', 'Error in updation of Property'); 
        }
    }
}

