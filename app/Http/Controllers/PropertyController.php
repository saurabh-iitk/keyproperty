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
    public function index(Request $request){
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Property View";
        $property_data = Property::select('properties.*', 'states.*', 'districts.*', 'users.id as uid', 'users.name')
            ->join('states', 'states.state_id', '=', 'properties.state_id')
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->where('user_id', $id)
            ->paginate(10);
        return view('admin.property.index',compact('title','property_data'));
        
        
    }
    
    public function create()
    {
        $user = Session::get('user');
        $role = Helper::fetch_role($user->role_id);
        $is_admin = $role->is_admin;
        if($is_admin == false)
        {
            $countPost=Helper::getAllowProperty();
            if($countPost==0)
            {
                return redirect()->route('property.index')->with('fail', 'You reached maximum posting level, Please upgrade your Plan'); 
            }
        }
        
      
        $id=Auth::user()->id;
        $user=User::where('id',$id)->first();
        $title=$user->name." : Add Property";
        $category_data=Category::get();
        $amenities_data=Amenities::get();
        $furnishing_data=Furnishing::get();
        $bhk_data=BHK::get();
        $state_data=State::get();
        return view('admin.property.add',compact('title','category_data','amenities_data','furnishing_data','bhk_data','state_data'));
    }
    
  public function store(Request $request)
    {
     
        $validator = Validator::make($request->all(), [
            'content' => 'required',
            'state_id' => 'required',
            'category_id' => 'required',
            ],
            [
                'content.required' => 'Please Enter some text or content for your property',
                'state_id.required' => 'Please choose property state',
                'category_id.required' => 'Please choose at least one category',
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
            Alert::html('Error during the data validate!', $html, 'error');
            return redirect()->back();
        }
        
        $user_id=Auth::user()->id;
        $category_id=$request->category_id;
        $bhk=$request->bhk;
        $title=$request->title;
        $gallery=$request->gallery;
        $furnishing=$request->furnishing;
        $amenties=$request->amenties;
        $default_price=$request->default;

        if($category_id == 1 || $category_id == 3 || $category_id == 4 || $category_id == 5 || $category_id == 6 || $category_id == 7)
        {
            if(empty($request->price) || empty($request->bhk))
            {
                return back()->with('fail', 'Please Enter BHK Price'); 
            }
            else
            {
                $price = $request->price; 
            }
        }
        else
        {
            $price = $request->unit_price; 
        }

      
        
        if(!empty(array_filter($gallery)))
        {
            $gallery=explode(",", $gallery[0]);
            $gallery=json_encode($gallery);
        }
        else
        {
            $gallery=NULL; 
        }
        
        if(empty($furnishing))
        {
            $furnishing=NULL;
        }
        else
        {
            $furnishing=json_encode($request->furnishing);
        }

        if(empty($amenties))
        {
            $amenties=NULL;
        }
        else
        {
            $amenties=json_encode($request->amenties);
        }
        
        $property = new Property();
        $property->bhk_id = json_encode(array($bhk));
        $property->property_type = $request->property_type;
        $property->state_id = $request->state_id;
        $property->city_id = $request->city_id;
        $property->locality = $request->locality;
        $property->title = $request->title;
        $property->pincode = $request->pincode;
        $property->address = $request->address;
        $property->map_lat = $request->map_lat;
        $property->map_lng = $request->map_lng;

        $property->category_id = $category_id[0];
        $property->short_content = $request->short_content;
        $property->content = $request->content;

        $property->floor_plan = $request->floor_plan;
        $property->youtube_link = $request->youtube_link;
        $property->brochure_link = $request->brochure_link;
        $property->video_file = $request->video_file;
        $property->gallery = $gallery;

        $property->no_bed = $request->no_bed;
        $property->no_bathroom = $request->no_bathroom;
        $property->total_floor = $request->total_floor;
        $property->which_floor = $request->which_floor;
        $property->total_parking = $request->total_parking;
        $property->year_built = $request->year_built;
        $property->facing = $request->facing;
        $property->area_unit = $request->area_unit;
        $property->area = $request->area;
        $property->square = $request->area;
        $property->def_price = $price;

        $property->furnishing = $furnishing;
        $property->is_sold = $request->is_sold;
        $property->possession = $request->possession;
        $property->assurity = $request->assurity;
        $property->amenties = $amenties;
        $property->feature_img = $request->feature_img;
        $property->user_id = $user_id;
        
        // dd($property);
        $property->save();

        $property_id=$property->id;
        
        if($category_id == 1 || $category_id == 3 || $category_id == 4 || $category_id == 5 || $category_id == 6 || $category_id == 7)
        {
            $bhk_id=$bhk;
            $default_price=$price;
            $bhk_arr = array(
                'property_id'=>$property_id,
                'amount'=>$amount,
                'bhk_id'=>$bhk_id,
                'user_id'=>$user_id,
                'price_status'=>$bhk_id,
            );  
            $price_id=Price::create($bhk_arr);
        }

        $property_seo_data = array(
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
        $property_seo=PropertySEO::create($property_seo_data);

        if($property_seo && $property)
        {
            return back()->with('pass', 'Property Record Saved Successfully'); 
        }
        else
        {
            return back()->with('fail', 'Unbale to Create Property'); 
        }  
    }






    
    // public function store(Request $request)
    // {
     
    //     $validator = Validator::make($request->all(), [
    //         'content' => 'required',
    //         'state_id' => 'required',
    //         'category_id' => 'required',
    //         ],
    //         [
    //             'content.required' => 'Please Enter some text or content for your property',
    //             'state_id.required' => 'Please choose property state',
    //             'category_id.required' => 'Please choose at least one category',
    //         ]
    //     );
        
       
    //     if ($validator->fails())
    //     {
    //         $html = "<ul style='list-style: none;'>";
    //           $message = $validator->messages()->get('*');
    //           foreach($message as $error) {
    //               $html .= "<li>$error[0]</li>";
    //             }
    //             $html .= "</ul>";
    //         Alert::html('Error during the data validate!', $html, 'error');
    //         return redirect()->back();
            
    //     }
        
        
    //     $id=Auth::user()->id;
    //     $bhk=$request->bhk;
    //     if(empty($bhk))
    //     {
    //         return back()->with('fail', 'Please choose at least one checkbox for BHK Price, default price and price value '); 
    //     }
        
    //     $gallery=$request->gallery;
        
       
    //     $def=$request->default;
    //     $cnt=count($bhk);
    //     $title=$request->title;
    //     $slug=Str::slug($title, '-');
        

    //     $category_id=$request->category_id;
    //     $category_id = implode(',', $category_id);
        
    //     $fur=$request->furnishing;
    //     $amen=$request->amenties;
        
    //     if(!empty(array_filter($gallery)))
    //     {
    //         $gallery=explode(",", $gallery[0]);
    //         $gallery=json_encode($gallery);
        
    //     }
    //     else
    //     {
    //         $gallery=NULL; 
    //     }
        
        
    //     $category=NULL;
    //     $category=json_encode($request->category_id);
        
        
    //     if(empty($fur)){
    //         $furnishing=NULL;
    //     }else{
    //         $furnishing=json_encode($request->furnishing);
    //     }
    //     if(empty($amen)){
    //         $amenties=NULL;
    //     }else{
    //         $amenties=json_encode($request->amenties);
    //     }
        
        
    //     $dataCheck=Property::where('title', $title)->where('code', $request->code)->where('city_id', $request->city_id)->count();
    //     if($dataCheck>0)
    //     {
    //         return back()->with('fail', 'Duplicate Property Title or Code found in same city'); 
    //     }
        
        
    //     $property = new Property();
       
    //     $property->bhk_id = json_encode($bhk);
    //     $property->code = $request->code;
    //     $property->title = $request->title;
    //     $property->slug = $slug;
    //     $property->content = $request->content;
    //     $property->short_content = $request->short_content;
    //     $property->youtube_link = $request->youtube_link;
    //     $property->brochure_link = $request->brochure_link;
    //     $property->feature_img = $request->feature_img;
    //     $property->video_file = $request->video_file;
    //     $property->floor_plan = $request->floor_plan;
    //     $property->gallery = $gallery;
    //     $property->no_bed = $request->no_bed;
    //     $property->square = $request->square;
    //     $property->no_garage = $request->no_garage;
    //     $property->year_built = $request->year_built;
    //     $property->area = $request->area;
    //     $property->state_id = $request->state_id;
    //     $property->city_id = $request->city_id;
    //     $property->pincode = $request->pincode;
    //     $property->address = $request->address;
    //     $property->locality = $request->locality;
    //     $property->map_lat = $request->map_lat;
    //     $property->map_lng = $request->map_lng;
    //     $property->category_id = $category_id;
    //     $property->property_type = $request->property_type;
    //     $property->furnishing = $furnishing;
    //     $property->is_sold = $request->is_sold;
    //     $property->amenties = $amenties;
    //     $property->user_id = $id;
    //     $property->save();
        
        
    //     $property_id=$property->id;
        
    //     if($cnt > 0)
    //     {
    //         for($i=0;$i<=$cnt-1;$i++)
    //         {
    //             $bhk_id=$bhk[$i];
    //             $price_id=$request->input("price".$bhk_id);
    //             $dataprice = array(
    //                 'property_id'=>$property_id,
    //                 'amount'=>$price_id,
    //                 'bhk_id'=>$bhk_id,
    //                 'user_id'=>$id,
    //                 'price_status'=>$def,
    //             );  
    //             $insert=Price::create($dataprice);
    //         }
    //         $price_data=Helper::fetchbhkPrice($def,$property_id,$id);
    //         $price=$price_data->amount;
    //         $property=Property::where('id',$property_id)->update(["def_price"=>$price]);

    //     }
    //     $dataseo = array(
    //         'property_id'=>$property_id,
    //         'seo_index'=>$request->seo_index,
    //         'seo_tag'=>$request->seo_tag,
    //         'seo_meta'=>$request->seo_meta,
    //         'seo_desc'=>$request->seo_desc,
    //         'seo_image'=>$request->seo_file,
    //         'facebook_title'=>$request->facebook_title,
    //         'facebook_desc'=>$request->facebook_desc,
    //         'twitter_title'=>$request->twitter_title,
    //         'twitter_desc'=>$request->twitter_desc,
    //     );

    //     $insert=PropertySEO::create($dataseo);
    //     if($insert)
    //     {
    //         return back()->with('pass', 'Property inserted Successfully...!'); 
    //     }
    //     else
    //     {
    //         return back()->with('fail', 'Error in insertion of Property'); 
    //     }  
    // }
    
    public function status(Request $request) {
        $id = $request->id;
        $data=Property::where('id',$id)->first();
        $status=$data->status;
        if($status==1){
            Property::where('id',$id)->update(['status'=>0]);
            return 0;
        }else{
            Property::where('id',$id)->update(['status'=>1]);
            return 1;
        }  
   }

   public function featured(Request $request)
   {
        $id = $request->id;
        $is_featured=$request->is_featured;
        Property::where('id', $id)->update(['is_featured'=> $is_featured]);
        $response['response'] = "UPDATE";
        return $response; 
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

    public function update(Request $request, $id)
        {
            $user_id = Auth::user()->id;
            $state_id = $request->state_id;
            // count function add R.D 
            $bhk = $request->bhk;
            $def_price = $request->def_price;

            // count function add R.D 
            $def = $request->default;

            $title = $request->title;
            $slug = Str::slug($title, '-');

            $category_id = $request->category_id;
            $fur = $request->furnishing;
            $amen = $request->amenties;
            
            // $gal = $request->gallery;
            // if (!empty(array_filter($request->gallery))) {
            //     $gallery = explode(",", $request->gallery[0]);
            //     $gallery = json_encode($gallery);
            // } else {
            //     $gallery = NULL;
            // }
            
            // New code Line In Image Update By R.D

            $gal = $request->gallery;
            if (!empty(array_filter($request->gallery))) {
                $gallery = explode(",", $request->gallery[0]);
                $gallery = array_map(function($item) {
                    return trim($item, '\\\"');
                }, $gallery);
                $gallery = json_encode($gallery);
            } else {
                $gallery = NULL;
            }

            // New code Line In Image Update By R.D

            

            if (empty($category_id)) {
                $category_id = NULL;
                return back()->with('fail', 'Please choose at least one category');
            } else {
                $category_id = $request->category_id;
                $category_id = implode(',', $category_id);
            }


            if (empty($fur)) {
                $furnishing = NULL;
            } else {
                $furnishing = json_encode($request->furnishing);
            }

            if (empty($amen)) {
                $amenties = NULL;
            } else {
                $amenties = json_encode($request->amenties);
            }

            $data_array = array(

                'bhk_id' => json_encode($bhk),
                'title' => $request->title,
                'code' => $request->code,
                'slug' => $slug,
                'short_content' => $request->short_content,
                'content' => $request->content,
                'youtube_link' => $request->youtube_link,
                'brochure_link' => $request->brochure_link,
                'feature_img' => $request->feature_img,
                'video_file' => $request->video_file,
                'floor_plan' => $request->floor_plan,
                'gallery' => $gallery,
                'no_bed' => $request->no_bed,
                'no_bathroom' => $request->no_bathroom,
                'total_floor' => $request->total_floor,
                'which_floor' => $request->which_floor,
                'facing' => $request->facing,
                'area_unit' => $request->area_unit,
                'square' => $request->square,
                'total_parking' => $request->total_parking,
                'year_built' => $request->year_built,
                'area' => $request->area,
                'state_id' => $state_id,
                'city_id' => $request->city_id,
                'pincode' => $request->pincode,
                'address' => $request->address,
                'map_lat' => $request->map_lat,
                'map_lng' => $request->map_lng,
                'category_id' => $category_id,
                'property_type' => $request->property_type,
                'furnishing' => $furnishing,
                'is_sold' => $request->is_sold,
                'assurity' => $request->assurity,
                'possession' => $request->possession,
                'def_price' => $request->def_price,
                'amenties' => $amenties,
                'user_id' => $user_id
            );

            $property = Property::where('id', $id)->update($data_array);
            $def_price = $request->input("def_price");
            $bhk_id = $request->input("bhk");
            if(isset($bhk_id) && isset($def_price))
            {
                $dataprice = array(
                    'amount' => $def_price,
                    'bhk_id' => $bhk_id,
                    'price_status' => $bhk_id,
                );
                Price::where('property_id', $id)->where('bhk_id', $bhk_id)->update($dataprice);
            }
           

            $dataseo = array(
                'seo_index' => $request->seo_index,
                'seo_tag' => $request->seo_tag,
                'seo_meta' => $request->seo_meta,
                'seo_desc' => $request->seo_desc,
                'seo_image' => $request->seo_file,
                'facebook_title' => $request->facebook_title,
                'facebook_desc' => $request->facebook_desc,
                'twitter_title' => $request->twitter_title,
                'twitter_desc' => $request->twitter_desc,
            );

            $updateSEO = PropertySEO::where('property_id', $id)->update($dataseo);

            if ($property) {
                return back()->with('pass', 'Property updated successfully.');
            } elseif ($updateSEO) {
                return back()->with('pass', 'Property updated successfully.');
            } else {
                return back()->with('fail', 'Error in updating both property details and SEO information.');
            }
        }
        
    // public function update(Request $request,$id){
        
    //     $user_id=Auth::user()->id;
    //     $state_id=$request->state_id;
    //     $bhk=$request->bhk;
    //     if(empty($bhk))
    //     {
    //         return back()->with('fail', 'Please choose at least one checkbox for BHK Price,default price and price value '); 
    //     }
    //     $def=$request->default;
    //     $cnt=count($bhk);
    //     $title=$request->title;
    //     $slug=Str::slug($title, '-');

    //     $gal=$request->gallery;
    //     $category_id=$request->category_id;
    //     $fur=$request->furnishing;
    //     $amen=$request->amenties;
    //     if(!empty(array_filter($request->gallery)))
    //     {
    //         $gallery=explode(",", $request->gallery[0]);
    //         $gallery=json_encode($gallery);
    //     }
    //     else
    //     {
    //         $gallery=NULL; 
    //     }
    //     if(empty($category_id))
    //     {
    //         $category_id=NULL;
    //         return back()->with('fail', 'Please choose at least one category'); 
    //     }
    //     else
    //     {
    //         $category_id=$request->category_id;
    //         $category_id = implode(',', $category_id);
    //     }
        
        
    //     if(empty($fur))
    //     {
    //         $furnishing=NULL;
    //     }
    //     else
    //     {
    //         $furnishing=json_encode($request->furnishing);
    //     }

    //     if(empty($amen))
    //     {
    //         $amenties=NULL;
    //     }
    //     else
    //     {
    //         $amenties=json_encode($request->amenties);
    //     }

    //     $data_array=array(
    
    //         'bhk_id'=>json_encode($bhk),
    //         'title'=>$request->title,
    //         'code'=>$request->code,
    //         'slug'=>$slug,
    //         'short_content'=>$request->short_content,
    //         'content'=>$request->content,
    //         'youtube_link'=>$request->youtube_link,
    //         'brochure_link'=>$request->brochure_link,
    //         'feature_img'=>$request->feature_img,
    //         'video_file'=>$request->video_file,
    //         'floor_plan'=>$request->floor_plan,
    //         'gallery'=>$gallery,
    //         'no_bed'=>$request->no_bed,
    //         'no_bathroom'=>$request->no_bathroom,
    //         'total_floor'=>$request->total_floor,
    //         'which_floor'=>$request->which_floor,
    //         'facing'=>$request->facing,
    //         'area_unit'=>$request->area_unit,
    //         'square'=>$request->square,
    //         'total_parking'=>$request->total_parking,
    //         'year_built'=>$request->year_built,
    //         'area'=>$request->area,
    //         'state_id'=>$state_id,
    //         'city_id'=>$request->city_id,
    //         'pincode'=>$request->pincode,
    //         'address'=>$request->address,
    //         'map_lat'=>$request->map_lat,
    //         'map_lng'=>$request->map_lng,
    //         'category_id'=>$category_id,
    //         'property_type'=>$request->property_type,
    //         'furnishing'=>$furnishing,
    //         'is_sold'=>$request->is_sold,
    //         'assurity'=>$request->assurity,
    //         'possession'=>$request->possession,
    //         'amenties'=>$amenties,
    //         'user_id'=>$user_id
    //     );

    //     $property=Property::where('id',$id)->update($data_array);
        
    //     if($cnt > 0){
    //         for($i=0;$i<=$cnt-1;$i++){
    //             $bhk_id=$bhk[$i];
    //             $price_id=$request->input("price".$bhk_id);
    //             $dataprice = array(
    //                 'amount'=>$price_id,
    //                 'bhk_id'=>$bhk_id,
    //                 'price_status'=>$def,
    //             );  
    //             $update=Price::where('property_id',$id)->where('bhk_id',$bhk_id)->update($dataprice);
    //         }
    //     }
    //     $dataseo = array(
    //         'seo_index'=>$request->seo_index,
    //         'seo_tag'=>$request->seo_tag,
    //         'seo_meta'=>$request->seo_meta,
    //         'seo_desc'=>$request->seo_desc,
    //         'seo_image'=>$request->seo_file,
    //         'facebook_title'=>$request->facebook_title,
    //         'facebook_desc'=>$request->facebook_desc,
    //         'twitter_title'=>$request->twitter_title,
    //         'twitter_desc'=>$request->twitter_desc,
    //     );
     
    //     $updateSEO = PropertySEO::where('property_id', $id)->update($dataseo);

    //     if ($property) {
    //         return back()->with('pass', 'Property updated successfully.');
    //     } 
    //     elseif ($updateSEO) {
    //         return back()->with('pass', 'Property updated successfully.');
    //     } 
    //      else {
    //         return back()->with('fail', 'Error in updating both property details and SEO information.');
    //     }
    // }

    public function getProperties(Request $request)
    {
        $user_id = Auth::user()->id;
        $perPage = $request->input('length', 10); // Number of items per page
        $page = $request->input('page', 1); // Current page number
        $search = $request->input('search.value'); // Search keyword
        $sortColumn = $request->input('order.0.column'); // Column index for sorting
        $sortDirection = $request->input('order.0.dir'); // Sort direction
  
        $query = Property::select('properties.title', 'properties.city_id', 'properties.is_featured', 'properties.state_id', 'properties.status', 'properties.user_id', 'properties.id', 'states.state', 'states.state_id', 'districts.districts', 'districts.district_id', 'users.id as uid', 'users.name', 'properties.status as property_status')
            ->join('states', 'states.state_id', '=', 'properties.state_id')
            ->join('districts', 'districts.district_id', '=', 'properties.city_id')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->where('user_id', $user_id);
    
        // Apply search filter
        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('states.state', 'like', '%' . $search . '%')
                    ->orWhere('districts.districts', 'like', '%' . $search . '%')
                    ->orWhere('properties.status', '=', $search);
            });
        }
    
        if ($sortColumn !== null) {
            $column = $request->input("columns.$sortColumn.data");
            $direction = $sortDirection === 'desc' ? 'desc' : 'asc';
        
            // Ensure that the column name is not empty before applying sorting
            if (!empty($column)) {
                $query->orderBy($column, $direction);
            }
        }
        
    
        $totalRecords = $query->count();
        $properties = $query->paginate($perPage);
    
        $response = array();
    
        $num = 1 + 10 * ($page - 1);
    
        foreach ($properties as $single) {
            $response[] = array(
                "id" => $num++,
                "property_id" => $single->id,
                "title" => $single->title,
                "state" => $single->state,
                "districts" => $single->districts,
                "name" => $single->name,
                "property_status" => $single->property_status,
                "is_featured" => $single->is_featured,
            );
        }
    
        return response()->json([
            'data' => $response,
            'recordsFiltered' => $totalRecords,
            'recordsTotal' => $totalRecords
        ]);
    }
}