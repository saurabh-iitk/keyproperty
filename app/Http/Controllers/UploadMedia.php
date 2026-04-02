<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Models\Media;
use App\Models\ProfileSetting;
use Image;
use Auth;
use Alert;
use File;
use Helper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;


class UploadMedia extends Controller
{
    
    // public function getMedia(Request $request){
        //     $id=Auth::user()->id;
    //     $media=Media::where('user_id',$id)->orderBy('id', 'desc')->paginate(16);
    //     return view('admin.media',compact('media'))->render();
    // }

    public function getMedia(Request $request)
    {
        $media_selected ='';
        $user_id = Auth::user()->id;
        $media = Media::where('user_id', $user_id)->latest()->paginate(16);
        $page = 1;
        if (isset($request->page))
        {
            $page = $request->page;
        }

        if (isset($request->ids)) {
            $ids = explode(',', $request->ids);
            $media_selected =  Media::where('user_id', $user_id)
            ->whereIn('id', $ids)->get();
        }
        if (isset($request->page) && $request->page==1) {
            $ids = explode(',', $request->ids);
            $media_selected =  Media::where('user_id', $user_id)
            ->whereIn('id', $ids)->get();
        }
        return view('admin.media', compact('media', 'media_selected', 'page'))->render();
    }

    public function getMediaCount(){
        $id=Auth::user()->id;
        $countmedia=Media::where('user_id',$id)->count();
        return $countmedia;
    }
    public function store(Request $request)
    {
        $website_url = url('/');
        $base_path = base_path();
        $public_path = $base_path.'/public';
        $upload_path= $public_path . '/uploads';
        $media_path= $upload_path . '/media';
        
        $user_id=Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'icon' => 'mimes:jpg,png,jpeg|max:2048',
            ],
            [
                'icon.max' => 'Icon size is too large user maximum 2 mb file',
                'icon.mimes' => 'Icon must be of the following file type: jpeg, png or jpg.'
            ]
        );
        if ($validator->fails()) {
                $html = "<ul style='list-style: none;'>";
                  $message = $validator->messages()->get('*');
                  foreach($message as $error) {
                      $html .= "<li>$error[0]</li>";
                    }
                    $html .= "</ul>";
                
                Alert::html('Error during the Image validate!', $html, 'fail');
                return redirect()->back();
                
        }else{
                 if($request->TotalFiles > 0)
                    {
                        for ($x = 0; $x < $request->TotalFiles; $x++) 
                        {
                            if ($request->hasFile('files'.$x)) 
                            {
                                $file = $request->file('files'.$x);
                                $icon = rand(100,999).time().$user_id.'.'.$file->getClientOriginalExtension();
                                $waterMarkUrl = $website_url.'/html/images/header-logo.png';
                                $imgFile = Image::make($file->getRealPath());
                                $imgFile->insert($waterMarkUrl, 'center', 5, 5);
                                $imgFile->resize(1000, 1000, function ($constraint) {
                                $constraint->aspectRatio();
                                })->save($media_path.'/'.$icon);
                                
                                $url = $media_path.'/'.$icon;
                                $s3_path = '/uploads/media/';
                                $url = html_entity_decode($url);
                                $contents=   Storage::disk('s3')->put($s3_path.$icon, file_get_contents($url));
                                @unlink($url); // removing local image from server
                                $insert['file_name'] = $icon;
                                $insert['file_path'] = $s3_path;
                                $insert['user_id'] = $user_id;
                                $insert['server'] = 's3';
                                $insertData=Media::create($insert);
                            }
                        }
                        if($insertData){
                           $media=Media::where('user_id',$user_id)->orderBy('id', 'desc')->paginate(16);
                           return view('admin.media',compact('media'))->render();
                        }

                    }else
                    {
                        return response()->json(["message" => "File uploading error."]);
                    }
            } 
    }
    public function fetch_media(Request $request)
    {
    $user_id=Auth::user()->id;
     if($request->ajax())
     {
      $media=Media::where('user_id',$user_id)->orderBy('id', 'desc')->paginate(16);
      return view('admin.media', compact('media'))->render();
     }
    }
    
     public function getmultiplemedia(Request $request){
       $public_path = Helper::cdn_path('/uploads/media/');
       $media=$request->value;
       foreach($media as $val){

        $img=Media::where('id',$val)->first();
        echo '<div class="image-item"><div class="inner"><img src="'.$public_path.$img->file_name.'" style="width:140px;height:140px;"></div></div>';
       }
        
    }
    public function getSinglemedia(Request $request){
        $public_path = Helper::cdn_path('/uploads/media/');
        $media=$request->value;
        $img=Media::find($media);
        if($img)
        {
            echo '<img src="'.$public_path.$img->file_name.'">';
        }
    }

    public function removeMedia(Request $request){
        $user_id=Auth::user()->id;
        $value=$request->value;
        $delete=Media::whereIn('id',$value)->where('user_id',$user_id)->delete();
    }

   

    
}
